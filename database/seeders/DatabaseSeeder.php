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

        // Fix notification timestamps to match related records
        $this->fixNotificationTimestamps($schema);
    }

    /**
     * Fix notification timestamps to match their related records
     */
    private function fixNotificationTimestamps(?string $schema): void
    {
        $schemaPrefix = $schema ? $schema . '.' : '';

        // Fix message notifications
        DB::statement("
            UPDATE {$schemaPrefix}notification n
            SET timestamp = m.timestamp
            FROM {$schemaPrefix}message m
            WHERE n.content LIKE '%new message from%'
            AND (n.id = m.idjobseeker OR n.id = m.idemployer)
            AND n.timestamp > m.timestamp
        ");

        // Fix application notifications for employers
        DB::statement("
            UPDATE {$schemaPrefix}notification n
            SET timestamp = a.timestamp
            FROM {$schemaPrefix}application a
            JOIN {$schemaPrefix}job_offer jo ON a.idoffer = jo.idoffer
            WHERE n.content LIKE '%received a new application for%'
            AND n.id = jo.idemployer
            AND n.timestamp > a.timestamp
        ");

        // Fix report notifications
        DB::statement("
            UPDATE {$schemaPrefix}notification n
            SET timestamp = r.timestamp
            FROM {$schemaPrefix}report r
            WHERE n.content LIKE '%administrator has submitted a new report%'
            AND n.id = r.id
            AND n.timestamp > r.timestamp
        ");

        // Fix report warning notifications
        DB::statement("
            UPDATE {$schemaPrefix}notification n
            SET timestamp = r.timestamp
            FROM {$schemaPrefix}report r
            WHERE n.content LIKE 'Warning: You have received%report%'
            AND n.id = r.id
            AND n.timestamp > r.timestamp
        ");

        // Fix application status change notifications
        DB::statement("
            UPDATE {$schemaPrefix}notification n
            SET timestamp = a.timestamp
            FROM {$schemaPrefix}application a
            WHERE n.content LIKE '%application status has been updated%'
            AND n.id = a.idjobseeker
            AND n.timestamp > a.timestamp
        ");

        $this->command?->info('Fixed notification timestamps');
    }
}
