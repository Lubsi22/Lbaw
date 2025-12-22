<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder {
    
    public function run(): void {
        $schema = env('DB_SCHEMA');
        
        $path = base_path('database/db-seed.sql');
        
        if (!File::exists($path)) {
            $this->command?->error("SQL seed file not found at: $path");
            return;
        }

        $sql = file_get_contents($path);

        if ($schema !== null) {
            DB::statement("SELECT set_config('app.schema', ?, false)", [$schema]);
        }
        
        if (env('USE_RAW_SQL_SEED', true)) {
            DB::unprepared($sql);
        } else {
            $this->command?->info('Skipping raw SQL seed because USE_RAW_SQL_SEED is false.');
        }

        $this->command?->info('Database seeded using schema: ' . ($schema ?? 'public (default)'));

        $tableName = ($schema ? $schema . '.' : '') . 'users';
        
        $tableExists = DB::scalar("SELECT to_regclass(?)", [$tableName]);
        
        if ($tableExists) {
            $maxId = DB::scalar("SELECT MAX(id) FROM {$tableName}");

            if ($maxId) {
                DB::statement(
                    "SELECT setval(pg_get_serial_sequence('{$tableName}', 'id'), {$maxId})"
                );
                $this->command?->info("Fixed 'users' sequence to start at ID: " . ($maxId + 1));
            }
        }

        $this->fixNotificationTimestamps($schema);
        $this->seedMockFiles();
    }

    /**
     * Fix notification timestamps to match their related records
     */
    private function fixNotificationTimestamps(?string $schema): void {
        $schemaPrefix = $schema ? $schema . '.' : '';

        $updates = [
            "UPDATE {$schemaPrefix}notification n SET timestamp = m.timestamp FROM {$schemaPrefix}message m WHERE n.content LIKE '%new message from%' AND (n.id = m.idjobseeker OR n.id = m.idemployer) AND n.timestamp > m.timestamp",
            "UPDATE {$schemaPrefix}notification n SET timestamp = a.timestamp FROM {$schemaPrefix}application a JOIN {$schemaPrefix}job_offer jo ON a.idoffer = jo.idoffer WHERE n.content LIKE '%received a new application for%' AND n.id = jo.idemployer AND n.timestamp > a.timestamp",
            "UPDATE {$schemaPrefix}notification n SET timestamp = r.timestamp FROM {$schemaPrefix}report r WHERE n.content LIKE '%administrator has submitted a new report%' AND n.id = r.id AND n.timestamp > r.timestamp",
            "UPDATE {$schemaPrefix}notification n SET timestamp = r.timestamp FROM {$schemaPrefix}report r WHERE n.content LIKE 'Warning: You have received%report%' AND n.id = r.id AND n.timestamp > r.timestamp",
            "UPDATE {$schemaPrefix}notification n SET timestamp = a.timestamp FROM {$schemaPrefix}application a WHERE n.content LIKE '%application status has been updated%' AND n.id = a.idjobseeker AND n.timestamp > a.timestamp"
        ];

        foreach ($updates as $query) {
            DB::statement($query);
        }

        $this->command?->info('Fixed notification timestamps.');
    }

    /**
     * Copy Mock Images and CVs to Storage
     */
    private function seedMockFiles(): void {
        $this->command?->info('Copying mock assets to storage...');

        $folders = [
            'profiles' => 'profiles',
            'cvs'  => 'cvs',
        ];

        foreach ($folders as $srcFolder => $destFolder) {
            $sourcePath = database_path("seeders/assets/{$srcFolder}");

            if (!File::exists($sourcePath)) {
                if (!File::exists(database_path("seeders/assets"))) {
                    File::makeDirectory(database_path("seeders/assets"));
                }
                $this->command?->warn("Source folder not found: {$sourcePath} (Skipping copy)");
                continue;
            }

            Storage::disk('public')->makeDirectory($destFolder);

            $files = File::files($sourcePath);
            $count = 0;

            foreach ($files as $file) {
                $filename = $file->getFilename();
                Storage::disk('public')->put(
                    "{$destFolder}/{$filename}",
                    File::get($file->getRealPath())
                );
                $count++;
            }
            $this->command?->info("Copied {$count} files from {$srcFolder}.");
        }

        $this->command?->info('Mock assets setup complete.');
    }
}