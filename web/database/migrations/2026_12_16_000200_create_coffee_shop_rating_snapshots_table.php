<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shop_rating_snapshots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('coffee_shop_id')->constrained('coffee_shops')->restrictOnDelete();
            $table->string('provider', 80);
            $table->decimal('rating', 5, 4);
            $table->unsignedInteger('rating_count')->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->timestamp('captured_at');
            $table->boolean('is_current')->default(false)->index();
            $table->unsignedTinyInteger('current_slot')->nullable()->storedAs('CASE WHEN is_current = 1 THEN 1 ELSE NULL END');
            $table->unique(['coffee_shop_id', 'provider', 'current_slot'], 'rating_current_unique');
            $table->timestamps();
            $table->index(['coffee_shop_id', 'provider', 'captured_at'], 'rating_capture_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shop_rating_snapshots');
    }
};
