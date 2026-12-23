<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria_priorities', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('version');
            $table->foreignId('criterion_id')->constrained('criteria')->restrictOnDelete();
            $table->unsignedTinyInteger('position');
            $table->boolean('is_default')->default(false)->index();
            $table->unsignedTinyInteger('default_position')->nullable()->storedAs('CASE WHEN is_default = 1 THEN position ELSE NULL END')->unique();
            $table->unsignedBigInteger('default_criterion_id')->nullable()->storedAs('CASE WHEN is_default = 1 THEN criterion_id ELSE NULL END')->unique();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['version', 'criterion_id']);
            $table->unique(['version', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria_priorities');
    }
};
