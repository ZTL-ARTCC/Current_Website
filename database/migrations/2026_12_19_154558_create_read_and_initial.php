<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('read_and_initial_docs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('staff_id')->nullable()->references('id')->on('roster')->nullOnDelete();
            $table->integer('file_id')->nullable()->references('id')->on('files')->nullOnDelete();
            $table->text('memo');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_shown')->default(true);
            $table->string('group');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('read_and_initial_docs');
    }
};
