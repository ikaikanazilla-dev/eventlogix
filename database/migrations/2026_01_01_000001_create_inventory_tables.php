<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('item_categories')->restrictOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('total_stock')->default(0);
            $table->unsignedInteger('available_stock')->default(0);
            $table->unsignedInteger('borrowed_stock')->default(0);
            $table->unsignedInteger('damaged_stock')->default(0);
            $table->unsignedInteger('min_stock_threshold')->default(5);
            $table->string('storage_location')->nullable();
            $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat', 'dalam_perbaikan'])->default('baik')->index();
            $table->string('image_path')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'condition']);
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('type', [
                'initial',
                'addition',
                'adjustment_in',
                'adjustment_out',
                'borrow_out',
                'return_in',
                'damage_deduction',
                'repair_restore',
            ])->index();
            $table->integer('quantity');
            $table->unsignedInteger('previous_available');
            $table->unsignedInteger('new_available');
            $table->unsignedInteger('previous_total');
            $table->unsignedInteger('new_total');
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_code', 60)->nullable();
            $table->string('reason');
            $table->timestamps();

            $table->index(['item_id', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('items');
        Schema::dropIfExists('item_categories');
    }
};
