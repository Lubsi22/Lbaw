<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('userType');
                $table->string('name');
                $table->string('username')->unique();
                $table->string('password');
                $table->string('email')->unique();
                $table->string('phoneNumber')->unique();
                $table->string('profilePicturePath')->nullable();
                $table->string('location');
                $table->string('userStatus')->default('Active');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};
