<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shop_sources', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('coffee_shop_id')->constrained('coffee_shops')->restrictOnDelete();
            $table->string('source_type', 40);
            $table->string('source_url', 2048)->nullable();
            $table->string('source_reference', 255)->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['coffee_shop_id', 'source_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shop_sources');
    }
};
