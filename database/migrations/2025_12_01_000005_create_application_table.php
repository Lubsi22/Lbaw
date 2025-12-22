<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('application')) {

            Schema::create('application', function (Blueprint $table) {
                $table->id('idApplication');
                $table->text('briefDescription');
                $table->string('cvImagePath');
                $table->timestamp('timestamp')->useCurrent();
                $table->string('status');
                $table->boolean('is_hidden')->default(false);
                $table->foreignId('idOffer')->nullable()->constrained('job_offer', 'idOffer')->onUpdate('cascade')->onDelete('set null');
                $table->foreignId('idJobSeeker')->constrained('job_seeker', 'idJobSeeker')->onUpdate('cascade');
                $table->foreignId('idEmployer')->constrained('employer', 'idEmployer')->onUpdate('cascade');
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('application');
    }
};
