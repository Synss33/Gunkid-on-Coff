<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternative_scores', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('observation_id')->constrained('observations')->restrictOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->restrictOnDelete();
            $table->decimal('value', 14, 4);
            $table->text('evidence')->nullable();
            $table->enum('source_type', ['google_places', 'official_source', 'direct_survey', 'admin_input']);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['observation_id', 'criterion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternative_scores');
    }
};
