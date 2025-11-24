<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        // Ensure the users id sequence is at least the current max(id) so inserts don't conflict.
        DB::statement(
            "SELECT setval(pg_get_serial_sequence('users','id'), COALESCE((SELECT MAX(id) FROM users), 1))"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        // no-op: sequence state isn't reverted automatically
    }
};
