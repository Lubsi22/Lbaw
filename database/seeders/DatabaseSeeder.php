<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {
    /**
     * Runs database/thingy-seed.sql as-is.
     * The SQL reads current_setting('app.schema', true) and defaults to 'thingy'.
     */
    public function run(): void {
        // Get schema name from environment (e.g., .env or .env.testing)
        $schema = env('DB_SCHEMA');

        // Load the raw SQL file
        $path = base_path('database/db-seed.sql');
        $sql = file_get_contents($path);

        // If DB_SCHEMA is set, expose it to the SQL script
        // (the script reads it via current_setting('app.schema', true))
        if ($schema !== null) {
            DB::statement("SELECT set_config('app.schema', ?, false)", [$schema]);
        }
        
        if (env('USE_RAW_SQL_SEED', true)) {
            DB::unprepared($sql);
        } else {
            $this->command?->info('Skipping raw SQL seed because USE_RAW_SQL_SEED is false.');
        }

        // Show a message in the Artisan console
        $this->command?->info('Database seeded using schema: ' . ($schema ?? 'thingy (default)'));

        $tableName = $schema . '.users';

        $maxId = DB::scalar("SELECT MAX(id) FROM {$tableName}");

        if ($maxId) {
            DB::statement(
                "SELECT setval(pg_get_serial_sequence('{$tableName}', 'id'), {$maxId})"
            );
            $this->command?->info("Fixed 'users' sequence to starts at ID: " . ($maxId + 1));
        }
    }
}
