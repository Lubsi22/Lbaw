<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        // Create the notification table in the lbaw2524 schema if it doesn't exist
        DB::statement(
            <<<'SQL'
        CREATE TABLE IF NOT EXISTS lbaw2524.notification (
            idNotification SERIAL PRIMARY KEY,
            content TEXT NOT NULL,
            "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
            isRead BOOLEAN NOT NULL DEFAULT FALSE,
            id INTEGER REFERENCES lbaw2524.users(id) ON UPDATE CASCADE
        );

        CREATE INDEX IF NOT EXISTS idx_notification_idUser ON lbaw2524.notification USING BTREE (id);
        SQL
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        DB::statement('DROP TABLE IF EXISTS lbaw2524.notification CASCADE');
    }
};
