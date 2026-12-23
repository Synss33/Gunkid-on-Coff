<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('coffee_shop_id')->constrained('coffee_shops')->restrictOnDelete();
            $table->string('item_code', 60);
            $table->string('name', 150);
            $table->string('category', 80)->nullable();
            $table->unsignedInteger('price_rp');
            $table->boolean('is_price_reference')->default(false);
            $table->enum('source_type', ['google_places', 'official_source', 'direct_survey', 'admin_input']);
            $table->string('source_reference', 2048)->nullable();
            $table->date('observed_on')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['coffee_shop_id', 'item_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
