<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('database:check')]
#[Description('Display the actual database identity and master data counts without credentials')]
class DatabaseCheck extends Command
{
    public function handle(): int
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $identity = in_array($driver, ['mysql', 'mariadb'], true)
            ? (array) DB::selectOne('SELECT DATABASE() AS database_name, VERSION() AS server_version')
            : ['database_name' => $connection->getDatabaseName(), 'server_version' => DB::selectOne('SELECT sqlite_version() AS version')->version];

        $this->table(['Property', 'Value'], [
            ['Driver', $driver],
            ['Database', $identity['database_name']],
            ['Server', $identity['server_version']],
            ['Districts', DB::table('districts')->count()],
            ['Criteria', DB::table('criteria')->count()],
            ['Facilities', DB::table('facilities')->count()],
            ['Reference points', DB::table('reference_points')->count()],
            ['Verified current reference points', DB::table('reference_points')->where('is_current', true)->where('verification_status', 'verified')->count()],
            ['Coffee shops', DB::table('coffee_shops')->count()],
        ]);

        return self::SUCCESS;
    }
}
