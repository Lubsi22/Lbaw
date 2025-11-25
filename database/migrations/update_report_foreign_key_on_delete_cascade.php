<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report', function (Blueprint $table) {
            $table->dropForeign('report_idoffer_fkey');

            $table->integer('idoffer')->nullable()->change();

            $table->foreign('idoffer')
                ->references('idoffer')->on('job_offer')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('report', function (Blueprint $table) {
            $table->dropForeign('report_idoffer_fkey');

            $table->integer('idoffer')->nullable(false)->change();

            $table->foreign('idoffer')
                  ->references('idoffer')->on('job_offer');
        });
    }
};