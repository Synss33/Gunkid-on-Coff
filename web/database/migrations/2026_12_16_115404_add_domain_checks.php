<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach ($this->checks() as $table => $checks) {
            foreach ($checks as $name => $expression) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expression})");
            }
        }
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach ($this->checks() as $table => $checks) {
            foreach (array_keys($checks) as $name) {
                $clause = DB::getDriverName() === 'mariadb' ? 'DROP CONSTRAINT' : 'DROP CHECK';
                DB::statement("ALTER TABLE {$table} {$clause} {$name}");
            }
        }
    }

    /** @return array<string, array<string, string>> */
    private function checks(): array
    {
        return [
            'coffee_shops' => [
                'shop_latitude_range' => 'latitude BETWEEN -90 AND 90',
                'shop_longitude_range' => 'longitude BETWEEN -180 AND 180',
            ],
            'menu_items' => ['menu_price_positive' => 'price_rp > 0'],
            'coffee_shop_facilities' => ['facility_available_boolean' => 'available IN (0, 1)'],
            'reference_points' => [
                'reference_latitude_range' => 'latitude BETWEEN -90 AND 90',
                'reference_longitude_range' => 'longitude BETWEEN -180 AND 180',
                'reference_current_verified' => "is_current = 0 OR verification_status = 'verified'",
            ],
            'coffee_shop_rating_snapshots' => ['snapshot_rating_range' => 'rating BETWEEN 1 AND 5'],
            'observations' => [
                'observation_version_positive' => 'version > 0',
                'observation_rating_range' => 'rating BETWEEN 1 AND 5',
                'observation_current_verified' => "is_current = 0 OR observation_status = 'verified'",
                'observation_latitude_range' => 'reference_latitude BETWEEN -90 AND 90',
                'observation_longitude_range' => 'reference_longitude BETWEEN -180 AND 180',
            ],
            'alternative_scores' => ['score_value_positive' => 'value > 0'],
            'criteria_priorities' => [
                'priority_position_range' => 'position BETWEEN 1 AND 5',
                'priority_version_positive' => 'version > 0',
            ],
        ];
    }
};
