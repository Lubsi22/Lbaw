<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('job_offer')) {

            Schema::create('job_offer', function (Blueprint $table) {
                $table->id('idOffer');
                $table->string('tag')->nullable();
                $table->string('title');
                $table->text('details');
                $table->text('companyContext')->nullable();
                $table->text('description');
                $table->json('listOfRequirements');
                $table->json('listOfContacts');
                $table->double('salary')->nullable();
                $table->string('schedule');
                $table->timestamp('startDate');
                $table->timestamp('endDate');
                $table->string('jobOfferStatus')->default('Pending');
                $table->boolean('isActive')->default(false);
                $table->foreignId('idEmployer')->constrained('employer', 'idEmployer')->onUpdate('cascade');
                $table->integer('views')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        \Illuminate\Support\Facades\DB::statement('DROP TABLE IF EXISTS job_offer CASCADE');
    }
};
