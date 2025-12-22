<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('admin')) {

            Schema::create('admin', function (Blueprint $table) {
                $table->id('idAdmin');
                $table->string('username')->unique();
                $table->string('password');
                $table->string('email')->unique();
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('admins');
    }
};
