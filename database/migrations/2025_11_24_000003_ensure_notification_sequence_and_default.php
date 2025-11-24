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
        // Create or fix the sequence, ensure default and ownership, and sync its value
        DB::statement(
            <<<'SQL'
        DO $$
        DECLARE
            seq regclass;
            seq_name text := 'lbaw2524.notification_idnotification_seq';
            max_id bigint;
        BEGIN
            -- ensure schema exists
            PERFORM 1 FROM pg_namespace WHERE nspname = 'lbaw2524';
            IF NOT FOUND THEN
                EXECUTE 'CREATE SCHEMA IF NOT EXISTS lbaw2524';
            END IF;

            -- create sequence if missing
            BEGIN
                SELECT to_regclass(seq_name) INTO seq;
            EXCEPTION WHEN others THEN
                seq := NULL;
            END;
            IF seq IS NULL THEN
                EXECUTE format('CREATE SEQUENCE %I', seq_name);
            END IF;

            -- ensure table exists before proceeding
            IF EXISTS (SELECT 1 FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace WHERE c.relname='notification' AND n.nspname='lbaw2524') THEN
                -- set default on column to use sequence
                EXECUTE format('ALTER TABLE lbaw2524.notification ALTER COLUMN idNotification SET DEFAULT nextval(%L)', seq_name);

                -- make sequence owned by the table column
                EXECUTE format('ALTER SEQUENCE %I OWNED BY lbaw2524.notification.idNotification', seq_name);

                -- sync sequence to current max
                EXECUTE 'SELECT COALESCE(MAX(idNotification),0) FROM lbaw2524.notification' INTO max_id;
                IF max_id IS NULL THEN
                    max_id := 0;
                END IF;
                EXECUTE format('SELECT setval(%L, %s, true)', seq_name, max_id);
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
        // Nothing destructive here; leave sequence in place
    }
};
