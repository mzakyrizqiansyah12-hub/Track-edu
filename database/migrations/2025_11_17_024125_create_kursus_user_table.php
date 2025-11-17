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
        Schema::create('kursus_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('nama')->cascadeOnDelete();
            $table->foreignId('kursus_id')->constrained('kursus')->cascadeOnDelete();
            $table->string('nilai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kursus_user');
    }
};
