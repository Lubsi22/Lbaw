<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('employer')) {

            Schema::create('employer', function (Blueprint $table) {
                $table->foreignId('idEmployer')->primary()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
                $table->text('aboutUs');
                $table->string('tag')->nullable();
                $table->string('ceo');
                $table->string('chro')->nullable();
                $table->string('team')->nullable();
                $table->string('headquarters');
                $table->double('revenue')->nullable();
                $table->integer('activeJobOffers')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('employer');
    }
};
