<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('read_and_initial_initials', function (Blueprint $table) {
            $table->integer('read_and_initial_doc_id')->references('id')->on('read_and_initial_docs')->cascadeOnDelete();
            $table->integer('controller_id')->references('id')->on('roster')->cascaseOnDelete();
            $table->string('ip');
            $table->timestamps();

            $table->primary(['read_and_initial_doc_id', 'controller_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('read_and_initial_initials');
    }
};
