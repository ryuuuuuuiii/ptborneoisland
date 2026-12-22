<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->decimal('destination_lat', 10, 7)->nullable()->after('destination_city');
            $table->decimal('destination_lng', 10, 7)->nullable()->after('destination_lat');
            $table->string('courier_name', 100)->nullable()->after('status');
            $table->string('tracking_number', 100)->nullable()->after('courier_name');
            $table->string('estimated_arrival', 100)->nullable()->after('tracking_number');
            $table->string('tracking_stage', 40)->default('diterima')->after('estimated_arrival');
        });

        Schema::create('inquiry_tracking_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inquiry_id')->constrained()->cascadeOnDelete();
            $table->string('stage', 40)->default('diterima');
            $table->string('title', 140);
            $table->string('location_name', 180)->nullable();
            $table->text('description')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->timestamp('logged_at')->nullable();
            $table->timestamps();

            $table->index(['inquiry_id', 'logged_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiry_tracking_logs');

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn([
                'destination_lat',
                'destination_lng',
                'courier_name',
                'tracking_number',
                'estimated_arrival',
                'tracking_stage',
            ]);
        });
    }
};
