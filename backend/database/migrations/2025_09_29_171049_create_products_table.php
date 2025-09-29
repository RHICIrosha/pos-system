<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique(); // Product SKU
            $table->string('barcode')->unique()->nullable(); // Barcode for scanner
            $table->text('description')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->decimal('price', 10, 2); // Sale price
            $table->decimal('cost_price', 10, 2)->nullable(); // Cost price for profit calculation
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock_level')->default(0); // For stock alerts
            $table->string('unit')->default('piece'); // piece, kg, gram, etc.
            $table->string('image')->nullable(); // Product image path
            $table->boolean('is_active')->default(true);
            $table->boolean('track_stock')->default(true);
            $table->date('expiry_date')->nullable(); // For perishable items
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories');
            $table->index(['is_active', 'barcode']);
            $table->index(['category_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
