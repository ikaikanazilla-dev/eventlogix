<?php

namespace Database\Seeders;

use App\Enums\BorrowingStatus;
use App\Enums\DistributionStatus;
use App\Enums\EventStatus;
use App\Enums\ItemCondition;
use App\Enums\RequestStatus;
use App\Enums\StockMovementType;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\ConditionLog;
use App\Models\Distribution;
use App\Models\DistributionDetail;
use App\Models\DistributionStatusHistory;
use App\Models\Event;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LogisticRequest;
use App\Models\RequestDetail;
use App\Models\ReturnRecord;
use App\Models\ReturnRecordDetail;
use App\Models\StockMovement;
use App\Models\User;
use App\Notifications\EventLogixNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = (string) config('demo.password', 'password');
        $demoAccounts = config('demo.accounts', []);

        // 1. Users for all 4 roles (synced with config/demo.php)
        $admin = User::updateOrCreate(
            ['email' => $demoAccounts['admin_gudang']['email'] ?? 'admin@eventlogix.com'],
            [
                'name' => $demoAccounts['admin_gudang']['name'] ?? 'Budi Santoso',
                'password' => Hash::make($demoPassword),
                'role' => UserRole::AdminGudang,
                'phone' => $demoAccounts['admin_gudang']['phone'] ?? '0812-1000-0001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $coordinator = User::updateOrCreate(
            ['email' => $demoAccounts['koordinator_event']['email'] ?? 'koordinator@eventlogix.com'],
            [
                'name' => $demoAccounts['koordinator_event']['name'] ?? 'Sarah Jenkins',
                'password' => Hash::make($demoPassword),
                'role' => UserRole::KoordinatorEvent,
                'phone' => $demoAccounts['koordinator_event']['phone'] ?? '0812-1000-0002',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $coordinator2 = User::updateOrCreate(
            ['email' => 'koordinator2@eventlogix.com'],
            [
                'name' => 'Raka Wijaya',
                'password' => Hash::make($demoPassword),
                'role' => UserRole::KoordinatorEvent,
                'phone' => '0812-1000-0005',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $officer = User::updateOrCreate(
            ['email' => $demoAccounts['petugas_lapangan']['email'] ?? 'petugas@eventlogix.com'],
            [
                'name' => $demoAccounts['petugas_lapangan']['name'] ?? 'Andi Pratama',
                'password' => Hash::make($demoPassword),
                'role' => UserRole::PetugasLapangan,
                'phone' => $demoAccounts['petugas_lapangan']['phone'] ?? '0812-1000-0003',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => $demoAccounts['manajer']['email'] ?? 'manajer@eventlogix.com'],
            [
                'name' => $demoAccounts['manajer']['name'] ?? 'Arthur Pendragon',
                'password' => Hash::make($demoPassword),
                'role' => UserRole::Manajer,
                'phone' => $demoAccounts['manajer']['phone'] ?? '0812-1000-0004',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Categories
        $categoriesData = [
            ['name' => 'Audio Equipment', 'description' => 'Speakers, mixers, microphones, and sound processors.'],
            ['name' => 'Lighting System', 'description' => 'LED Par, moving heads, trusses, and DMX controllers.'],
            ['name' => 'Stage & Rigging', 'description' => 'Modular stage decks, barriers, and rigging hoists.'],
            ['name' => 'Visual & LED Display', 'description' => 'LED videotron panels, projectors, and switchers.'],
            ['name' => 'Power & Cabling', 'description' => 'Generators, power distribution boxes, and XLR/power cables.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = ItemCategory::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
        }

        // 3. Inventory Items
        $itemsData = [
            [
                'category' => 'Audio Equipment',
                'code' => 'BRG-0001',
                'name' => 'Speaker Active 15" JBL EON',
                'total_stock' => 24,
                'available_stock' => 16,
                'borrowed_stock' => 8,
                'damaged_stock' => 0,
                'min_stock_threshold' => 5,
                'storage_location' => 'Rak A-01',
                'condition' => ItemCondition::Baik,
            ],
            [
                'category' => 'Audio Equipment',
                'code' => 'BRG-0002',
                'name' => 'Wireless Mic Shure ULXD',
                'total_stock' => 20,
                'available_stock' => 12,
                'borrowed_stock' => 6,
                'damaged_stock' => 2,
                'min_stock_threshold' => 5,
                'storage_location' => 'Rak A-02',
                'condition' => ItemCondition::RusakRingan,
            ],
            [
                'category' => 'Audio Equipment',
                'code' => 'BRG-0003',
                'name' => 'Digital Mixer Midas M32',
                'total_stock' => 6,
                'available_stock' => 4,
                'borrowed_stock' => 2,
                'damaged_stock' => 0,
                'min_stock_threshold' => 2,
                'storage_location' => 'Rak A-03',
                'condition' => ItemCondition::Baik,
            ],
            [
                'category' => 'Lighting System',
                'code' => 'BRG-0004',
                'name' => 'LED Par 54 RGBW',
                'total_stock' => 60,
                'available_stock' => 44,
                'borrowed_stock' => 14,
                'damaged_stock' => 2,
                'min_stock_threshold' => 15,
                'storage_location' => 'Rak B-01',
                'condition' => ItemCondition::Baik,
            ],
            [
                'category' => 'Lighting System',
                'code' => 'BRG-0005',
                'name' => 'Moving Head Beam 230W',
                'total_stock' => 16,
                'available_stock' => 12,
                'borrowed_stock' => 4,
                'damaged_stock' => 0,
                'min_stock_threshold' => 4,
                'storage_location' => 'Rak B-02',
                'condition' => ItemCondition::Baik,
            ],
            [
                'category' => 'Visual & LED Display',
                'code' => 'BRG-0006',
                'name' => 'LED Videotron Panel P3.9',
                'total_stock' => 80,
                'available_stock' => 68,
                'borrowed_stock' => 10,
                'damaged_stock' => 2,
                'min_stock_threshold' => 10,
                'storage_location' => 'Rak C-01',
                'condition' => ItemCondition::Baik,
            ],
            [
                'category' => 'Stage & Rigging',
                'code' => 'BRG-0007',
                'name' => 'Modular Stage Deck 1x2m',
                'total_stock' => 40,
                'available_stock' => 36,
                'borrowed_stock' => 4,
                'damaged_stock' => 0,
                'min_stock_threshold' => 8,
                'storage_location' => 'Zone D-01',
                'condition' => ItemCondition::Baik,
            ],
            [
                'category' => 'Power & Cabling',
                'code' => 'BRG-0008',
                'name' => 'Power Distro Box 3-Phase',
                'total_stock' => 8,
                'available_stock' => 3,
                'borrowed_stock' => 4,
                'damaged_stock' => 1,
                'min_stock_threshold' => 4,
                'storage_location' => 'Rak E-01',
                'condition' => ItemCondition::RusakRingan,
            ],
        ];

        $items = [];
        foreach ($itemsData as $data) {
            $item = Item::updateOrCreate(
                ['code' => $data['code']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'name' => $data['name'],
                    'description' => "Peralatan produksi profesional {$data['name']} untuk kebutuhan event.",
                    'total_stock' => $data['total_stock'],
                    'available_stock' => $data['available_stock'],
                    'borrowed_stock' => $data['borrowed_stock'],
                    'damaged_stock' => $data['damaged_stock'],
                    'min_stock_threshold' => $data['min_stock_threshold'],
                    'storage_location' => $data['storage_location'],
                    'condition' => $data['condition'],
                ]
            );
            $items[$data['code']] = $item;

            if ($item->stockMovements()->count() === 0) {
                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $admin->id,
                    'type' => StockMovementType::Initial,
                    'quantity' => $item->total_stock,
                    'previous_available' => 0,
                    'new_available' => $item->available_stock,
                    'previous_total' => 0,
                    'new_total' => $item->total_stock,
                    'reference_type' => Item::class,
                    'reference_id' => $item->id,
                    'reference_code' => $item->code,
                    'reason' => 'Initial warehouse stock registration',
                ]);
            }
        }

        // 4. Events
        $event1 = Event::updateOrCreate(
            ['code' => 'EVT-2026-001'],
            [
                'coordinator_id' => $coordinator->id,
                'name' => 'Annual Tech Summit 2026',
                'organizer' => 'PT Inovasi Nusantara',
                'location' => 'Jakarta Convention Center, Hall A',
                'start_date' => now()->addDays(5)->toDateString(),
                'end_date' => now()->addDays(7)->toDateString(),
                'description' => 'Konferensi teknologi tahunan dengan main stage dan 3 breakout rooms.',
                'status' => EventStatus::InPreparation,
            ]
        );

        $event2 = Event::updateOrCreate(
            ['code' => 'EVT-2026-002'],
            [
                'coordinator_id' => $coordinator->id,
                'name' => 'Corporate Gala Dinner',
                'organizer' => 'Bank Mandiri',
                'location' => 'Hotel Mulia Senayan, Grand Ballroom',
                'start_date' => now()->addDays(12)->toDateString(),
                'end_date' => now()->addDays(12)->toDateString(),
                'description' => 'Malam penghargaan tahunan dengan pertunjukan musik dan pencahayaan panggung.',
                'status' => EventStatus::Planned,
            ]
        );

        $event3 = Event::updateOrCreate(
            ['code' => 'EVT-2026-003'],
            [
                'coordinator_id' => $coordinator2->id,
                'name' => 'Indie Music Festival',
                'organizer' => 'SoundWave Collective',
                'location' => 'GBK Madya Stadium',
                'start_date' => now()->subDays(2)->toDateString(),
                'end_date' => now()->addDays(1)->toDateString(),
                'description' => 'Festival musik outdoor dengan panggung utama dan tata cahaya penuh.',
                'status' => EventStatus::Ongoing,
            ]
        );

        // 5. Logistic Requests + Approved Borrowing + Distribution
        if (LogisticRequest::count() === 0) {
            // Request 1: Submitted (awaiting approval)
            $req1 = LogisticRequest::create([
                'request_number' => 'REQ-2026-0001',
                'event_id' => $event2->id,
                'coordinator_id' => $coordinator->id,
                'requested_date' => now()->toDateString(),
                'delivery_date' => now()->addDays(11)->toDateString(),
                'destination' => 'Hotel Mulia Senayan, Grand Ballroom',
                'notes' => 'Mohon pastikan mic wireless baterai penuh.',
                'status' => RequestStatus::Submitted,
            ]);
            RequestDetail::create([
                'logistic_request_id' => $req1->id,
                'item_id' => $items['BRG-0001']->id,
                'requested_qty' => 4,
            ]);
            RequestDetail::create([
                'logistic_request_id' => $req1->id,
                'item_id' => $items['BRG-0004']->id,
                'requested_qty' => 10,
            ]);

            // Request 2: Approved + Borrowing + Active Distribution
            $req2 = LogisticRequest::create([
                'request_number' => 'REQ-2026-0002',
                'event_id' => $event1->id,
                'coordinator_id' => $coordinator->id,
                'requested_date' => now()->subDays(1)->toDateString(),
                'delivery_date' => now()->addDays(4)->toDateString(),
                'destination' => 'JCC Hall A - Loading Dock 2',
                'notes' => 'Pengiriman pagi pukul 08:00 WIB.',
                'status' => RequestStatus::ReadyForDistribution,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subHours(6),
            ]);
            RequestDetail::create([
                'logistic_request_id' => $req2->id,
                'item_id' => $items['BRG-0001']->id,
                'requested_qty' => 8,
                'approved_qty' => 8,
                'fulfilled_qty' => 8,
            ]);
            RequestDetail::create([
                'logistic_request_id' => $req2->id,
                'item_id' => $items['BRG-0003']->id,
                'requested_qty' => 2,
                'approved_qty' => 2,
                'fulfilled_qty' => 2,
            ]);

            $brw = Borrowing::create([
                'borrowing_number' => 'BRW-2026-0001',
                'logistic_request_id' => $req2->id,
                'event_id' => $event1->id,
                'borrower_id' => $coordinator->id,
                'borrowed_date' => now()->toDateString(),
                'expected_return_date' => $event1->end_date->copy()->addDay()->toDateString(),
                'status' => BorrowingStatus::Active,
                'notes' => 'Alokasi untuk Annual Tech Summit 2026',
            ]);
            BorrowingDetail::create([
                'borrowing_id' => $brw->id,
                'item_id' => $items['BRG-0001']->id,
                'allocated_qty' => 8,
            ]);
            BorrowingDetail::create([
                'borrowing_id' => $brw->id,
                'item_id' => $items['BRG-0003']->id,
                'allocated_qty' => 2,
            ]);

            $dist = Distribution::create([
                'distribution_number' => 'DST-2026-0001',
                'logistic_request_id' => $req2->id,
                'event_id' => $event1->id,
                'field_officer_id' => $officer->id,
                'destination' => 'JCC Hall A - Loading Dock 2',
                'delivery_date' => now()->addDays(4)->toDateString(),
                'status' => DistributionStatus::Ready,
                'sender_name' => $admin->name,
                'notes' => 'Siap diambil oleh petugas lapangan.',
            ]);
            DistributionDetail::create([
                'distribution_id' => $dist->id,
                'item_id' => $items['BRG-0001']->id,
                'allocated_qty' => 8,
            ]);
            DistributionDetail::create([
                'distribution_id' => $dist->id,
                'item_id' => $items['BRG-0003']->id,
                'allocated_qty' => 2,
            ]);
            DistributionStatusHistory::create([
                'distribution_id' => $dist->id,
                'user_id' => $admin->id,
                'from_status' => null,
                'to_status' => DistributionStatus::Preparing->value,
                'notes' => 'Persiapan unit selesai.',
                'created_at' => now()->subHours(4),
            ]);
            DistributionStatusHistory::create([
                'distribution_id' => $dist->id,
                'user_id' => $admin->id,
                'from_status' => DistributionStatus::Preparing->value,
                'to_status' => DistributionStatus::Ready->value,
                'notes' => 'Surat jalan diterbitkan dan siap pickup.',
                'created_at' => now()->subHours(2),
            ]);

            // Condition log sample
            ConditionLog::create([
                'item_id' => $items['BRG-0002']->id,
                'event_id' => $event3->id,
                'reported_by' => $officer->id,
                'previous_condition' => ItemCondition::Baik,
                'current_condition' => ItemCondition::RusakRingan,
                'quantity_affected' => 2,
                'inspection_date' => now()->toDateString(),
                'description' => 'Antena receiver patah pada 2 unit mic saat loading.',
            ]);

            // Activity logs & Notifications
            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'seed_initialized',
                'module' => 'system',
                'reference_code' => 'SYSTEM',
                'summary' => 'Sistem EVENTLOGIX diinisialisasi dengan data operasional awal.',
                'created_at' => now(),
            ]);

            $admin->notify(new EventLogixNotification(
                'Permintaan Logistik Baru',
                'REQ-2026-0001 untuk Corporate Gala Dinner menunggu verifikasi stok.',
                'logistics',
                route('logistics.index')
            ));
        }

        // 7. Completed Event + ReturnRecord (both Baik & Rusak Ringan) for full demo readiness
        $event4 = Event::updateOrCreate(
            ['code' => 'EVT-2026-004'],
            [
                'coordinator_id' => $coordinator->id,
                'name' => 'Jakarta Digital Forum 2026',
                'organizer' => 'Kementerian Ekonomi Kreatif',
                'location' => 'Balai Kartini, Nusa Indah Theater',
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->subDays(8)->toDateString(),
                'description' => 'Forum diskusi digital nasional yang telah selesai dilaksanakan.',
                'status' => EventStatus::Completed,
            ]
        );

        if (! LogisticRequest::where('request_number', 'REQ-2026-0003')->exists()) {
            $req3 = LogisticRequest::create([
                'request_number' => 'REQ-2026-0003',
                'event_id' => $event4->id,
                'coordinator_id' => $coordinator->id,
                'requested_date' => now()->subDays(14)->toDateString(),
                'delivery_date' => now()->subDays(11)->toDateString(),
                'destination' => 'Balai Kartini, Jakarta Selatan',
                'notes' => 'Setup audio & lighting panggung utama.',
                'status' => RequestStatus::Completed,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDays(13),
            ]);

            RequestDetail::create([
                'logistic_request_id' => $req3->id,
                'item_id' => $items['BRG-0002']->id,
                'requested_qty' => 4,
                'approved_qty' => 4,
                'fulfilled_qty' => 4,
            ]);
            RequestDetail::create([
                'logistic_request_id' => $req3->id,
                'item_id' => $items['BRG-0004']->id,
                'requested_qty' => 8,
                'approved_qty' => 8,
                'fulfilled_qty' => 8,
            ]);

            $brw2 = Borrowing::create([
                'borrowing_number' => 'BRW-2026-0002',
                'logistic_request_id' => $req3->id,
                'event_id' => $event4->id,
                'borrower_id' => $coordinator->id,
                'borrowed_date' => now()->subDays(11)->toDateString(),
                'expected_return_date' => now()->subDays(7)->toDateString(),
                'actual_return_date' => now()->subDays(7)->toDateString(),
                'status' => BorrowingStatus::Returned,
                'notes' => 'Pengembalian selesai dengan 2 unit mic rusak ringan.',
            ]);

            $bd1 = BorrowingDetail::create([
                'borrowing_id' => $brw2->id,
                'item_id' => $items['BRG-0002']->id,
                'allocated_qty' => 4,
                'returned_good_qty' => 2,
                'returned_damaged_qty' => 2,
            ]);
            $bd2 = BorrowingDetail::create([
                'borrowing_id' => $brw2->id,
                'item_id' => $items['BRG-0004']->id,
                'allocated_qty' => 8,
                'returned_good_qty' => 8,
                'returned_damaged_qty' => 0,
            ]);

            $dist2 = Distribution::create([
                'distribution_number' => 'DST-2026-0002',
                'logistic_request_id' => $req3->id,
                'event_id' => $event4->id,
                'field_officer_id' => $officer->id,
                'destination' => 'Balai Kartini, Jakarta Selatan',
                'delivery_date' => now()->subDays(11)->toDateString(),
                'status' => DistributionStatus::Returned,
                'sender_name' => $admin->name,
                'receiver_name' => 'Panitia Balai Kartini',
                'receiver_phone' => '0812-8899-7766',
                'picked_up_at' => now()->subDays(11)->setHour(8),
                'delivered_at' => now()->subDays(11)->setHour(10),
                'received_at' => now()->subDays(11)->setHour(11),
                'returned_at' => now()->subDays(7)->setHour(15),
                'notes' => 'Pengiriman dan pengembalian selesai.',
            ]);
            DistributionDetail::create([
                'distribution_id' => $dist2->id,
                'item_id' => $items['BRG-0002']->id,
                'allocated_qty' => 4,
                'delivered_qty' => 4,
                'returned_qty' => 4,
            ]);
            DistributionDetail::create([
                'distribution_id' => $dist2->id,
                'item_id' => $items['BRG-0004']->id,
                'allocated_qty' => 8,
                'delivered_qty' => 8,
                'returned_qty' => 8,
            ]);
            DistributionStatusHistory::create([
                'distribution_id' => $dist2->id,
                'user_id' => $officer->id,
                'from_status' => DistributionStatus::Delivered->value,
                'to_status' => DistributionStatus::Returned->value,
                'notes' => 'Semua unit telah dikembalikan ke gudang.',
                'created_at' => now()->subDays(7)->setHour(15),
            ]);

            $ret = ReturnRecord::create([
                'return_number' => 'RET-2026-0001',
                'borrowing_id' => $brw2->id,
                'distribution_id' => $dist2->id,
                'inspected_by' => $admin->id,
                'return_date' => now()->subDays(7)->toDateString(),
                'notes' => 'Inspeksi pengembalian pasca Jakarta Digital Forum 2026.',
            ]);
            ReturnRecordDetail::create([
                'return_record_id' => $ret->id,
                'borrowing_detail_id' => $bd1->id,
                'item_id' => $items['BRG-0002']->id,
                'returned_qty' => 2,
                'condition' => ItemCondition::Baik,
                'notes' => '2 unit mic kondisi normal.',
            ]);
            ReturnRecordDetail::create([
                'return_record_id' => $ret->id,
                'borrowing_detail_id' => $bd1->id,
                'item_id' => $items['BRG-0002']->id,
                'returned_qty' => 2,
                'condition' => ItemCondition::RusakRingan,
                'notes' => '2 unit antena patah saat pembongkaran.',
            ]);
            ReturnRecordDetail::create([
                'return_record_id' => $ret->id,
                'borrowing_detail_id' => $bd2->id,
                'item_id' => $items['BRG-0004']->id,
                'returned_qty' => 8,
                'condition' => ItemCondition::Baik,
                'notes' => 'Seluruh LED Par berfungsi baik.',
            ]);
        }

        if ($admin->notifications()->count() === 0) {
            $admin->notify(new EventLogixNotification(
                'Permintaan Logistik Baru',
                'REQ-2026-0001 untuk Corporate Gala Dinner menunggu verifikasi stok.',
                'logistics',
                route('logistics.index')
            ));
        }
        if ($coordinator->notifications()->count() === 0) {
            $coordinator->notify(new EventLogixNotification(
                'Distribusi Siap Dikirim',
                'DST-2026-0001 untuk Annual Tech Summit 2026 siap diambil petugas lapangan.',
                'distribution',
                route('distributions.index')
            ));
        }
        if ($officer->notifications()->count() === 0) {
            $officer->notify(new EventLogixNotification(
                'Tugas Pengiriman Baru',
                'DST-2026-0001 ke JCC Hall A - Loading Dock 2 menunggu pickup.',
                'distribution',
                route('distributions.index')
            ));
        }
        if ($manager->notifications()->count() === 0) {
            $manager->notify(new EventLogixNotification(
                'Laporan Pengembalian & Kondisi',
                'RET-2026-0001 mencatat 2 unit Wireless Mic Shure ULXD dalam kondisi Rusak Ringan.',
                'condition',
                route('conditions.index')
            ));
        }
    }
}
