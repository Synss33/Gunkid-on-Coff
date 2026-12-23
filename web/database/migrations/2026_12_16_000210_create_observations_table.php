<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('observations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('coffee_shop_id')->constrained('coffee_shops')->restrictOnDelete();
            $table->unsignedSmallInteger('version');
            $table->string('rubric_version', 50);
            $table->date('observed_on')->nullable();
            $table->enum('source_type', ['google_places', 'official_source', 'direct_survey', 'admin_input']);
            $table->string('source_reference', 2048)->nullable();
            $table->json('indicators')->nullable();
            $table->foreignId('reference_point_id')->nullable()->constrained('reference_points')->restrictOnDelete();
            $table->string('reference_name', 150)->nullable();
            $table->decimal('reference_latitude', 9, 7)->nullable();
            $table->decimal('reference_longitude', 10, 7)->nullable();
            $table->decimal('rating', 5, 4)->nullable();
            $table->string('rating_source', 80)->nullable();
            $table->date('rating_recorded_on')->nullable();
            $table->text('notes')->nullable();
            $table->enum('observation_status', ['draft', 'verified', 'rejected'])->default('draft')->index();
            $table->boolean('is_current')->default(false)->index();
            $table->unsignedTinyInteger('current_slot')->nullable()->storedAs('CASE WHEN is_current = 1 THEN 1 ELSE NULL END');
            $table->unique(['coffee_shop_id', 'current_slot'], 'observation_current_unique');
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->unique(['coffee_shop_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observations');
    }
};
