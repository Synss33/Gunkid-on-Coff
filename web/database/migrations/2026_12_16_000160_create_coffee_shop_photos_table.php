<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shop_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('coffee_shop_id')->constrained('coffee_shops')->cascadeOnDelete();
            $table->string('path', 2048);
            $table->string('alt_text', 255)->nullable();
            $table->string('credit', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['coffee_shop_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shop_photos');
    }
};
