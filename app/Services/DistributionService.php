<?php

namespace App\Services;

use App\Enums\DistributionStatus;
use App\Enums\RequestStatus;
use App\Models\Distribution;
use App\Models\DistributionDetail;
use App\Models\DistributionStatusHistory;
use App\Models\LogisticRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DistributionService
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly NotificationService $notificationService,
    ) {}

    public function generateDistributionNumber(): string
    {
        $year = now()->format('Y');
        $next = (int) Distribution::max('id') + 1;

        do {
            $num = sprintf('DST-%s-%04d', $year, $next);
            $exists = Distribution::where('distribution_number', $num)->exists();
            $next++;
        } while ($exists);

        return $num;
    }

    public function createFromRequest(
        LogisticRequest $request,
        User $actor,
        ?int $fieldOfficerId,
        string $deliveryDate,
        string $destination,
        ?string $senderName = null,
        ?string $notes = null,
    ): Distribution {
        return DB::transaction(function () use ($request, $actor, $fieldOfficerId, $deliveryDate, $destination, $senderName, $notes) {
            /** @var LogisticRequest $lockedRequest */
            $lockedRequest = LogisticRequest::query()
                ->with(['details', 'event'])
                ->whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedRequest->status, [
                RequestStatus::Approved,
                RequestStatus::Preparation,
                RequestStatus::ReadyForDistribution,
            ], true)) {
                throw new InvalidArgumentException("Permintaan {$lockedRequest->request_number} belum disetujui untuk distribusi.");
            }

            if ($lockedRequest->distributions()->exists()) {
                throw new InvalidArgumentException("Distribusi untuk permintaan {$lockedRequest->request_number} sudah dibuat sebelumnya.");
            }

            $distribution = Distribution::create([
                'distribution_number' => $this->generateDistributionNumber(),
                'logistic_request_id' => $lockedRequest->id,
                'event_id' => $lockedRequest->event_id,
                'field_officer_id' => $fieldOfficerId,
                'destination' => $destination,
                'delivery_date' => $deliveryDate,
                'status' => DistributionStatus::Preparing,
                'sender_name' => $senderName ?? $actor->name,
                'notes' => $notes,
            ]);

            foreach ($lockedRequest->details as $detail) {
                $qty = $detail->approved_qty > 0 ? $detail->approved_qty : $detail->requested_qty;
                DistributionDetail::create([
                    'distribution_id' => $distribution->id,
                    'item_id' => $detail->item_id,
                    'allocated_qty' => $qty,
                    'delivered_qty' => 0,
                    'returned_qty' => 0,
                ]);
            }

            DistributionStatusHistory::create([
                'distribution_id' => $distribution->id,
                'user_id' => $actor->id,
                'from_status' => null,
                'to_status' => DistributionStatus::Preparing->value,
                'notes' => 'Distribusi dibuat dari permintaan ' . $lockedRequest->request_number,
                'created_at' => now(),
            ]);

            if ($lockedRequest->status === RequestStatus::Approved) {
                $lockedRequest->status = RequestStatus::Preparation;
                $lockedRequest->save();
            }

            $this->activityLogger->log(
                $actor,
                'distribution_created',
                'distributions',
                "Distribusi {$distribution->distribution_number} dibuat untuk {$lockedRequest->event->name}.",
                $distribution,
                $distribution->distribution_number,
            );

            if ($fieldOfficerId) {
                $officer = User::find($fieldOfficerId);
                if ($officer) {
                    $this->notificationService->notifyUser(
                        $officer,
                        'Tugas Distribusi Baru',
                        "Anda ditugaskan untuk distribusi {$distribution->distribution_number} ke {$destination}.",
                        'distribution',
                        route('distributions.show', $distribution),
                    );
                }
            }

            return $distribution->fresh(['details.item', 'fieldOfficer', 'event']);
        });
    }

    public function transitionStatus(
        Distribution $distribution,
        DistributionStatus $nextStatus,
        User $actor,
        array $payload = [],
    ): Distribution {
        return DB::transaction(function () use ($distribution, $nextStatus, $actor, $payload) {
            /** @var Distribution $locked */
            $locked = Distribution::query()
                ->with(['details', 'logisticRequest', 'event'])
                ->whereKey($distribution->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status->isCompleted() && $nextStatus !== DistributionStatus::Returned) {
                throw new InvalidArgumentException("Distribusi {$locked->distribution_number} sudah selesai dan tidak dapat diubah.");
            }

            if (! $locked->status->canTransitionTo($nextStatus)) {
                throw new InvalidArgumentException("Transisi distribusi dari {$locked->status->label()} ke {$nextStatus->label()} tidak diizinkan.");
            }

            $from = $locked->status;
            $locked->status = $nextStatus;

            if ($nextStatus === DistributionStatus::PickedUp) {
                $locked->picked_up_at = now();
            } elseif ($nextStatus === DistributionStatus::Delivered) {
                $locked->delivered_at = now();
                foreach ($locked->details as $detail) {
                    $detail->delivered_qty = $detail->allocated_qty;
                    $detail->save();
                }
            } elseif ($nextStatus === DistributionStatus::Received) {
                $locked->received_at = now();
                $locked->receiver_name = $payload['receiver_name'] ?? $locked->receiver_name;
                $locked->receiver_phone = $payload['receiver_phone'] ?? $locked->receiver_phone;
                $locked->handover_photo_path = $payload['handover_photo_path'] ?? $locked->handover_photo_path;

                foreach ($locked->details as $detail) {
                    if ($detail->delivered_qty === 0) {
                        $detail->delivered_qty = $detail->allocated_qty;
                        $detail->save();
                    }
                }

                if ($locked->logisticRequest && $locked->logisticRequest->status !== RequestStatus::Completed) {
                    $locked->logisticRequest->status = RequestStatus::Completed;
                    $locked->logisticRequest->save();
                }
            } elseif ($nextStatus === DistributionStatus::Returned) {
                $locked->returned_at = now();
                foreach ($locked->details as $detail) {
                    $detail->returned_qty = $detail->delivered_qty ?: $detail->allocated_qty;
                    $detail->save();
                }
            }

            $locked->save();

            if ($nextStatus === DistributionStatus::Ready && $locked->logisticRequest?->status === RequestStatus::Preparation) {
                $locked->logisticRequest->status = RequestStatus::ReadyForDistribution;
                $locked->logisticRequest->save();
            }

            DistributionStatusHistory::create([
                'distribution_id' => $locked->id,
                'user_id' => $actor->id,
                'from_status' => $from->value,
                'to_status' => $nextStatus->value,
                'notes' => $payload['notes'] ?? null,
                'created_at' => now(),
            ]);

            $this->activityLogger->log(
                $actor,
                'distribution_' . $nextStatus->value,
                'distributions',
                "Distribusi {$locked->distribution_number} berubah status: {$from->label()} -> {$nextStatus->label()}.",
                $locked,
                $locked->distribution_number,
            );

            $this->notificationService->notifyRoles(
                ['admin_gudang', 'manajer'],
                'Update Status Distribusi',
                "Distribusi {$locked->distribution_number} ({$locked->event->name}) kini berstatus {$nextStatus->label()}.",
                'distribution',
                route('distributions.show', $locked),
            );

            if ($locked->logisticRequest?->coordinator) {
                $this->notificationService->notifyUser(
                    $locked->logisticRequest->coordinator,
                    'Update Pengiriman Logistik',
                    "Distribusi {$locked->distribution_number} kini berstatus {$nextStatus->label()}.",
                    'distribution',
                    route('distributions.show', $locked),
                );
            }

            return $locked->fresh(['details.item', 'statusHistories.user']);
        });
    }
}
