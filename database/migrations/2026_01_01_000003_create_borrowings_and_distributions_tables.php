<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('borrowing_number', 40)->unique();
            $table->foreignId('logistic_request_id')->constrained('logistic_requests')->restrictOnDelete();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->foreignId('borrower_id')->constrained('users')->restrictOnDelete();
            $table->date('borrowed_date');
            $table->date('expected_return_date')->index();
            $table->date('actual_return_date')->nullable();
            $table->enum('status', ['active', 'partial_returned', 'returned', 'overdue'])->default('active')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('borrowing_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('allocated_qty');
            $table->unsignedInteger('returned_good_qty')->default(0);
            $table->unsignedInteger('returned_damaged_qty')->default(0);
            $table->timestamps();

            $table->unique(['borrowing_id', 'item_id']);
        });

        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->string('distribution_number', 40)->unique();
            $table->foreignId('logistic_request_id')->constrained('logistic_requests')->restrictOnDelete();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->foreignId('field_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('destination');
            $table->date('delivery_date')->index();
            $table->enum('status', [
                'preparing',
                'ready',
                'picked_up',
                'in_transit',
                'delivered',
                'received',
                'returned',
            ])->default('preparing')->index();
            $table->string('sender_name')->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_phone', 30)->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('handover_photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('distribution_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribution_id')->constrained('distributions')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('allocated_qty');
            $table->unsignedInteger('delivered_qty')->default(0);
            $table->unsignedInteger('returned_qty')->default(0);
            $table->timestamps();

            $table->unique(['distribution_id', 'item_id']);
        });

        Schema::create('distribution_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribution_id')->constrained('distributions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('return_records', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 40)->unique();
            $table->foreignId('borrowing_id')->constrained('borrowings')->restrictOnDelete();
            $table->foreignId('distribution_id')->nullable()->constrained('distributions')->nullOnDelete();
            $table->foreignId('inspected_by')->constrained('users')->restrictOnDelete();
            $table->date('return_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('return_record_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('return_record_id')->constrained('return_records')->cascadeOnDelete();
            $table->foreignId('borrowing_detail_id')->constrained('borrowing_details')->restrictOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('returned_qty');
            $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat', 'dalam_perbaikan'])->default('baik');
            $table->string('notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_record_details');
        Schema::dropIfExists('return_records');
        Schema::dropIfExists('distribution_status_histories');
        Schema::dropIfExists('distribution_details');
        Schema::dropIfExists('distributions');
        Schema::dropIfExists('borrowing_details');
        Schema::dropIfExists('borrowings');
    }
};
