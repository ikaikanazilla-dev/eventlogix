<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coordinator_id')->constrained('users')->restrictOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('organizer');
            $table->string('location');
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'planned', 'in_preparation', 'ongoing', 'completed', 'cancelled'])
                ->default('draft')
                ->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('logistic_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 40)->unique();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->foreignId('coordinator_id')->constrained('users')->restrictOnDelete();
            $table->date('requested_date');
            $table->date('delivery_date')->index();
            $table->string('destination');
            $table->text('notes')->nullable();
            $table->enum('status', [
                'draft',
                'submitted',
                'stock_check',
                'approved',
                'rejected',
                'preparation',
                'ready_for_distribution',
                'completed',
            ])->default('draft')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('request_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logistic_request_id')->constrained('logistic_requests')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('requested_qty');
            $table->unsignedInteger('approved_qty')->default(0);
            $table->unsignedInteger('fulfilled_qty')->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['logistic_request_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_details');
        Schema::dropIfExists('logistic_requests');
        Schema::dropIfExists('events');
    }
};
