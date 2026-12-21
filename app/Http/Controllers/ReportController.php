<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\ConditionLog;
use App\Models\Distribution;
use App\Models\Event;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LogisticRequest;
use App\Models\ReturnRecord;
use App\Models\StockMovement;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public const REPORT_TYPES = [
        'inventory' => 'Laporan Inventaris Barang',
        'stock_movements' => 'Laporan Pergerakan Stok',
        'logistics_requests' => 'Laporan Permintaan Logistik',
        'borrowings' => 'Laporan Peminjaman Barang',
        'returns' => 'Laporan Pengembalian Barang',
        'distributions' => 'Laporan Distribusi & Pengiriman',
        'conditions' => 'Laporan Kondisi Peralatan',
        'event_logistics' => 'Laporan Logistik per Event',
    ];

    public function index(Request $request): View
    {
        $type = $this->resolveType($request->query('type', 'inventory'));
        $filters = $request->only(['start_date', 'end_date', 'event_id', 'item_id', 'category_id', 'user_id', 'status']);

        [$headings, $rows] = $this->buildReportData($type, $filters, 100);

        $events = Event::orderByDesc('start_date')->get();
        $items = Item::orderBy('name')->get();
        $categories = ItemCategory::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $reportTypes = self::REPORT_TYPES;

        return view('reports.index', compact(
            'type',
            'reportTypes',
            'headings',
            'rows',
            'filters',
            'events',
            'items',
            'categories',
            'users'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $type = $this->resolveType($request->query('type', 'inventory'));
        $filters = $request->only(['start_date', 'end_date', 'event_id', 'item_id', 'category_id', 'user_id', 'status']);

        [$headings, $rows] = $this->buildReportData($type, $filters, 500);
        $title = self::REPORT_TYPES[$type];

        $pdf = Pdf::loadView('reports.pdf', compact('title', 'type', 'headings', 'rows', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("EVENTLOGIX-{$type}-" . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $type = $this->resolveType($request->query('type', 'inventory'));
        $filters = $request->only(['start_date', 'end_date', 'event_id', 'item_id', 'category_id', 'user_id', 'status']);

        [$headings, $rows] = $this->buildReportData($type, $filters, 2000);

        $tempPath = storage_path("app/private/export-{$type}-" . uniqid() . '.xlsx');
        if (! is_dir(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0755, true);
        }

        $writer = new Writer();
        $writer->openToFile($tempPath);
        $writer->addRow(Row::fromValues($headings));
        foreach ($rows as $row) {
            $writer->addRow(Row::fromValues(array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $row)));
        }
        $writer->close();

        return response()->download(
            $tempPath,
            "EVENTLOGIX-{$type}-" . now()->format('Ymd-His') . '.xlsx'
        )->deleteFileAfterSend(true);
    }

    private function resolveType(string $type): string
    {
        return array_key_exists($type, self::REPORT_TYPES) ? $type : 'inventory';
    }

    /**
     * @return array{0: array<int, string>, 1: Collection<int, array<int, string|int>>}
     */
    private function buildReportData(string $type, array $filters, int $limit): array
    {
        $start = $filters['start_date'] ?? null;
        $end = $filters['end_date'] ?? null;
        $eventId = $filters['event_id'] ?? null;
        $itemId = $filters['item_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $userId = $filters['user_id'] ?? null;
        $status = $filters['status'] ?? null;

        return match ($type) {
            'inventory' => [
                ['Kode', 'Nama Barang', 'Kategori', 'Total Stok', 'Tersedia', 'Dipinjam', 'Rusak', 'Kondisi', 'Lokasi'],
                Item::query()
                    ->with('category')
                    ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
                    ->when($itemId, fn ($q) => $q->where('id', $itemId))
                    ->when($status, fn ($q) => $q->where('condition', $status))
                    ->orderBy('code')
                    ->limit($limit)
                    ->get()
                    ->map(fn (Item $i) => [
                        $i->code, $i->name, $i->category->name ?? '-',
                        $i->total_stock, $i->available_stock, $i->borrowed_stock, $i->damaged_stock,
                        $i->condition->label(), $i->storage_location ?? '-',
                    ]),
            ],

            'stock_movements' => [
                ['Tanggal', 'Kode Barang', 'Nama Barang', 'Tipe', 'Jumlah', 'Tersedia (Sblm -> Ssdh)', 'Referensi', 'Alasan', 'Pengguna'],
                StockMovement::query()
                    ->with(['item', 'user'])
                    ->when($start, fn ($q) => $q->whereDate('created_at', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('created_at', '<=', $end))
                    ->when($itemId, fn ($q) => $q->where('item_id', $itemId))
                    ->when($userId, fn ($q) => $q->where('user_id', $userId))
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(fn (StockMovement $m) => [
                        $m->created_at->format('d/m/Y H:i'),
                        $m->item->code ?? '-',
                        $m->item->name ?? '-',
                        $m->type->label(),
                        $m->quantity,
                        "{$m->previous_available} -> {$m->new_available}",
                        $m->reference_code ?? '-',
                        $m->reason,
                        $m->user->name ?? '-',
                    ]),
            ],

            'logistics_requests' => [
                ['No. Permintaan', 'Event', 'Koordinator', 'Tgl Kirim', 'Tujuan', 'Jumlah Item', 'Status'],
                LogisticRequest::query()
                    ->with(['event', 'coordinator', 'details'])
                    ->when($start, fn ($q) => $q->whereDate('requested_date', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('requested_date', '<=', $end))
                    ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
                    ->when($userId, fn ($q) => $q->where('coordinator_id', $userId))
                    ->when($status, fn ($q) => $q->where('status', $status))
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(fn (LogisticRequest $r) => [
                        $r->request_number,
                        $r->event->name ?? '-',
                        $r->coordinator->name ?? '-',
                        $r->delivery_date->format('d/m/Y'),
                        $r->destination,
                        $r->details->sum('requested_qty'),
                        $r->status->label(),
                    ]),
            ],

            'borrowings' => [
                ['No. Peminjaman', 'Event', 'Peminjam', 'Tgl Pinjam', 'Target Kembali', 'Total Alokasi', 'Sisa Belum Kembali', 'Status'],
                Borrowing::query()
                    ->with(['event', 'borrower', 'details'])
                    ->when($start, fn ($q) => $q->whereDate('borrowed_date', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('borrowed_date', '<=', $end))
                    ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
                    ->when($userId, fn ($q) => $q->where('borrower_id', $userId))
                    ->when($status, fn ($q) => $q->where('status', $status))
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(fn (Borrowing $b) => [
                        $b->borrowing_number,
                        $b->event->name ?? '-',
                        $b->borrower->name ?? '-',
                        $b->borrowed_date->format('d/m/Y'),
                        $b->expected_return_date->format('d/m/Y'),
                        $b->details->sum('allocated_qty'),
                        $b->details->sum(fn ($d) => $d->outstanding_qty),
                        $b->status->label(),
                    ]),
            ],

            'returns' => [
                ['No. Pengembalian', 'No. Peminjaman', 'Event', 'Tgl Kembali', 'Inspektor', 'Total Unit Kembali', 'Catatan'],
                ReturnRecord::query()
                    ->with(['borrowing.event', 'inspector', 'details'])
                    ->when($start, fn ($q) => $q->whereDate('return_date', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('return_date', '<=', $end))
                    ->when($userId, fn ($q) => $q->where('inspected_by', $userId))
                    ->latest('return_date')
                    ->limit($limit)
                    ->get()
                    ->map(fn (ReturnRecord $r) => [
                        $r->return_number,
                        $r->borrowing->borrowing_number ?? '-',
                        $r->borrowing->event->name ?? '-',
                        $r->return_date->format('d/m/Y'),
                        $r->inspector->name ?? '-',
                        $r->details->sum('returned_qty'),
                        $r->notes ?? '-',
                    ]),
            ],

            'distributions' => [
                ['No. Distribusi', 'Event', 'Petugas Lapangan', 'Tujuan', 'Tgl Kirim', 'Penerima', 'Status'],
                Distribution::query()
                    ->with(['event', 'fieldOfficer'])
                    ->when($start, fn ($q) => $q->whereDate('delivery_date', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('delivery_date', '<=', $end))
                    ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
                    ->when($userId, fn ($q) => $q->where('field_officer_id', $userId))
                    ->when($status, fn ($q) => $q->where('status', $status))
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(fn (Distribution $d) => [
                        $d->distribution_number,
                        $d->event->name ?? '-',
                        $d->fieldOfficer->name ?? 'Belum Ditugaskan',
                        $d->destination,
                        $d->delivery_date->format('d/m/Y'),
                        $d->receiver_name ?? '-',
                        $d->status->label(),
                    ]),
            ],

            'conditions' => [
                ['Tanggal', 'Kode Barang', 'Nama Barang', 'Event', 'Kondisi Sebelum', 'Kondisi Saat Ini', 'Unit Terdampak', 'Pelapor', 'Keterangan'],
                ConditionLog::query()
                    ->with(['item', 'event', 'reporter'])
                    ->when($start, fn ($q) => $q->whereDate('inspection_date', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('inspection_date', '<=', $end))
                    ->when($itemId, fn ($q) => $q->where('item_id', $itemId))
                    ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
                    ->when($status, fn ($q) => $q->where('current_condition', $status))
                    ->latest('inspection_date')
                    ->limit($limit)
                    ->get()
                    ->map(fn (ConditionLog $c) => [
                        $c->inspection_date->format('d/m/Y'),
                        $c->item->code ?? '-',
                        $c->item->name ?? '-',
                        $c->event->name ?? '-',
                        $c->previous_condition->label(),
                        $c->current_condition->label(),
                        $c->quantity_affected,
                        $c->reporter->name ?? '-',
                        $c->description,
                    ]),
            ],

            'event_logistics' => [
                ['Kode Event', 'Nama Event', 'Koordinator', 'Tanggal', 'Lokasi', 'Total Permintaan', 'Total Distribusi', 'Status'],
                Event::query()
                    ->with('coordinator')
                    ->withCount(['logisticRequests', 'distributions'])
                    ->when($start, fn ($q) => $q->whereDate('start_date', '>=', $start))
                    ->when($end, fn ($q) => $q->whereDate('end_date', '<=', $end))
                    ->when($eventId, fn ($q) => $q->where('id', $eventId))
                    ->when($userId, fn ($q) => $q->where('coordinator_id', $userId))
                    ->when($status, fn ($q) => $q->where('status', $status))
                    ->orderByDesc('start_date')
                    ->limit($limit)
                    ->get()
                    ->map(fn (Event $e) => [
                        $e->code,
                        $e->name,
                        $e->coordinator->name ?? '-',
                        $e->start_date->format('d/m/Y') . ' - ' . $e->end_date->format('d/m/Y'),
                        $e->location,
                        $e->logistic_requests_count,
                        $e->distributions_count,
                        $e->status->label(),
                    ]),
            ],
        };
    }
}
