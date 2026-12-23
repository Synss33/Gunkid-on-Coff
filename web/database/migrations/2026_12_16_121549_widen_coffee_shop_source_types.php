<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement('ALTER TABLE coffee_shop_sources MODIFY source_type VARCHAR(40) NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        $unsupportedSources = DB::table('coffee_shop_sources')
            ->whereNotIn('source_type', ['google_places', 'official_source', 'direct_survey', 'admin_input'])
            ->exists();

        if ($unsupportedSources) {
            throw new RuntimeException('Cannot restore the narrower source type while extended source values exist.');
        }

        DB::statement("ALTER TABLE coffee_shop_sources MODIFY source_type ENUM('google_places', 'official_source', 'direct_survey', 'admin_input') NOT NULL");
    }
};
