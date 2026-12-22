<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('size_label');
            $table->string('grain_type')->nullable();
            $table->string('packaging_type')->nullable();
            $table->decimal('weight_kg', 10, 2)->default(1);
            $table->unsignedBigInteger('price')->nullable();
            $table->string('price_unit')->default('pak');
            $table->integer('min_order_qty')->default(1);
            $table->string('stock_status')->default('available'); // available, preorder, custom
            $table->string('sku')->nullable();
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};

