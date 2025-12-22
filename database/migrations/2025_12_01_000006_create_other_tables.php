<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // message
        if (!Schema::hasTable('message')) {

            Schema::create('message', function (Blueprint $table) {
                $table->id('idMessage');
                $table->text('body');
                $table->timestamp('timestamp')->useCurrent();
                $table->foreignId('idJobSeeker')->constrained('job_seeker', 'idJobSeeker')->onUpdate('cascade');
                $table->foreignId('idEmployer')->constrained('employer', 'idEmployer')->onUpdate('cascade');
                $table->timestamps();
            });
        }

        // favorite
        if (!Schema::hasTable('favorite')) {

            Schema::create('favorite', function (Blueprint $table) {
                $table->foreignId('idJobSeeker')->constrained('job_seeker', 'idJobSeeker')->onUpdate('cascade')->onDelete('cascade');
                $table->foreignId('idOffer')->constrained('job_offer', 'idOffer')->onUpdate('cascade')->onDelete('cascade');
                $table->timestamp('timestamp')->useCurrent();
                $table->primary(['idJobSeeker', 'idOffer']);
            });
        }

        // notification
        if (!Schema::hasTable('notification')) {

            Schema::create('notification', function (Blueprint $table) {
                $table->id('idNotification');
                $table->text('content');
                $table->timestamp('timestamp')->useCurrent();
                $table->boolean('isRead')->default(false);
                $table->foreignId('id')->constrained('users')->onUpdate('cascade');
                $table->timestamps();
            });
        }

        // report
        if (!Schema::hasTable('report')) {

            Schema::create('report', function (Blueprint $table) {
                $table->id('idReport');
                $table->string('title')->nullable();
                $table->text('comment')->nullable();
                $table->timestamp('timestamp')->useCurrent();
                $table->foreignId('idOffer')->constrained('job_offer', 'idOffer')->onUpdate('cascade');
                $table->foreignId('id')->constrained('users')->onUpdate('cascade');
                $table->foreignId('idAdmin')->nullable()->constrained('admin', 'idAdmin')->onUpdate('cascade');
                $table->timestamps();
            });
        }

        // scheduled_interview
        if (!Schema::hasTable('scheduled_interview')) {

            Schema::create('scheduled_interview', function (Blueprint $table) {
                $table->id('idSchedule');
                $table->date('date');
                $table->string('locationURL');
                $table->foreignId('idApplication')->constrained('application', 'idApplication')->onUpdate('cascade')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('scheduled_interview');
        Schema::dropIfExists('report');
        Schema::dropIfExists('notification');
        Schema::dropIfExists('favorite');
        Schema::dropIfExists('message');
    }
};
