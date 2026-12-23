<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shop_facilities', function (Blueprint $table): void {
            $table->foreignId('coffee_shop_id')->constrained('coffee_shops')->restrictOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->restrictOnDelete();
            $table->boolean('available');
            $table->enum('source_type', ['google_places', 'official_source', 'direct_survey', 'admin_input']);
            $table->string('source_reference', 2048)->nullable();
            $table->date('observed_on')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->primary(['coffee_shop_id', 'facility_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shop_facilities');
    }
};
