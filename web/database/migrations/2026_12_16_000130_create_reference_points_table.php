<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reference_points', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('name', 150);
            $table->decimal('latitude', 9, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('purpose', 100);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('source_reference')->nullable();
            $table->boolean('is_current')->default(false)->index();
            $table->unsignedTinyInteger('current_slot')->nullable()->storedAs('CASE WHEN is_current = 1 THEN 1 ELSE NULL END')->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reference_points');
    }
};
