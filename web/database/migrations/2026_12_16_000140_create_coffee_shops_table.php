<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shops', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('district_id')->constrained('districts')->restrictOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('name', 180);
            $table->text('address')->nullable();
            $table->decimal('latitude', 9, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->text('opening_hours')->nullable();
            $table->unsignedSmallInteger('seat_count')->nullable();
            $table->string('seat_types', 100)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('website_url', 2048)->nullable();
            $table->string('google_place_id', 200)->nullable()->unique();
            $table->string('google_maps_url', 2048)->nullable();
            $table->enum('google_price_level', ['PRICE_LEVEL_UNSPECIFIED', 'PRICE_LEVEL_FREE', 'PRICE_LEVEL_INEXPENSIVE', 'PRICE_LEVEL_MODERATE', 'PRICE_LEVEL_EXPENSIVE', 'PRICE_LEVEL_VERY_EXPENSIVE'])->nullable();
            $table->timestamp('google_synced_at')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->date('verified_on')->nullable();
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft')->index();
            $table->timestamps();
            $table->index(['status', 'district_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shops');
    }
};
