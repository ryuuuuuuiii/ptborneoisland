<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('inquiry_code')->unique();
            $table->string('type')->default('penawaran')->index(); // penawaran, sampel, pertanyaan
            $table->string('customer_name');
            $table->string('company_name')->nullable();
            $table->string('contact');
            $table->string('email')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name')->nullable();
            $table->string('variant_label')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('estimated_total_kg', 12, 2)->nullable();
            $table->string('usage_sector')->nullable();
            $table->string('destination_city')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('baru')->index(); // baru, diproses, penawaran_terkirim, selesai, dibatalkan
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};

