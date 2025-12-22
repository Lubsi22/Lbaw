<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        if (!Schema::hasTable('job_seeker')) {

            Schema::create('job_seeker', function (Blueprint $table) {
                $table->foreignId('idJobSeeker')->primary()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
                $table->date('birthDate');
                $table->text('aboutMe')->nullable();
                $table->json('personalLinks')->nullable();
                $table->text('resume')->nullable();
                $table->json('experience')->nullable();
                $table->json('education')->nullable();
                $table->json('certifications')->nullable();
                $table->json('languages')->nullable();
                $table->timestamps();
            });
        }
    }


    public function down(): void {
        Schema::dropIfExists('job_seeker');
    }
};
