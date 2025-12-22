<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {        Schema::table('scheduled_interview', function (Blueprint $table) {
            DB::statement('ALTER TABLE scheduled_interview ALTER COLUMN "date" TYPE TIMESTAMP USING "date"::TIMESTAMP');
        });
    }

    public function down(): void
    {
        Schema::table('scheduled_interview', function (Blueprint $table) {
            DB::statement('ALTER TABLE scheduled_interview ALTER COLUMN "date" TYPE DATE');
        });
    }
};