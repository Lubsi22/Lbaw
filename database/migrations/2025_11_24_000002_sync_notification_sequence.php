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
        
        DB::statement(
            <<<'SQL'
        DO $$
        DECLARE
            seq_name text;
            max_id bigint;
        BEGIN
            IF EXISTS (
                SELECT 1 FROM pg_class c
                JOIN pg_namespace n ON n.oid = c.relnamespace
                WHERE c.relkind = 'r' AND n.nspname = 'lbaw2524' AND c.relname = 'notification'
            ) THEN
                seq_name := pg_get_serial_sequence('lbaw2524.notification','idNotification');
                IF seq_name IS NOT NULL THEN
                    EXECUTE 'SELECT COALESCE(MAX(idNotification),0) FROM lbaw2524.notification' INTO max_id;
                    IF max_id IS NULL THEN
                        max_id := 0;
                    END IF;
                    EXECUTE format('SELECT setval(%L, %s, true)', seq_name, max_id);
                END IF;
            END IF;
        END$$;
        SQL
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        // nothing to undo safely
    }
};
