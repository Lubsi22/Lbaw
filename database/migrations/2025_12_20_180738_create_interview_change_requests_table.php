<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interview_change_requests', function (Blueprint $table) {
            $table->id('id_change_request');
            $table->unsignedBigInteger('id_schedule');
            $table->dateTime('requested_date');
            $table->string('requested_location');
            $table->enum('status', ['Pending', 'Accepted', 'Rejected'])->default('Pending');
            $table->unsignedBigInteger('id_job_seeker');
            $table->timestamps();

            $table->foreign('id_schedule')->references('idschedule')->on('scheduled_interview')->onDelete('cascade');
            $table->foreign('id_job_seeker')->references('idjobseeker')->on('job_seeker')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_change_requests');
    }
};
