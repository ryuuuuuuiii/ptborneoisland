<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('Bahan Baku Alami');
            $table->string('tagline')->nullable();
            $table->string('badge_text')->nullable();
            $table->string('status')->default('active')->index(); // active, coming_soon, draft
            $table->boolean('is_featured')->default(true);
            $table->integer('sort_order')->default(0);

            $table->text('short_description');
            $table->longText('description')->nullable();

            $table->string('composition')->nullable();
            $table->string('grain_options')->nullable();
            $table->string('color')->nullable();
            $table->string('moisture_content')->nullable();
            $table->string('grade')->nullable();
            $table->string('origin')->default('Indonesia');
            $table->string('min_order')->nullable();
            $table->string('shelf_life')->nullable();
            $table->text('lab_test_info')->nullable();
            $table->text('certification_info')->nullable();

            $table->json('specifications')->nullable();
            $table->json('advantages')->nullable();
            $table->json('applications')->nullable();
            $table->json('usage_steps')->nullable();
            $table->integer('dosage_kg_per_ha')->default(1500);

            $table->string('main_image')->nullable();

            $table->string('video_title')->nullable();
            $table->text('video_description')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_file')->nullable();
            $table->string('video_thumbnail')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

