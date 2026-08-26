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
        Schema::create('Course_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnupdate();
            $table->foreignId('course_id')->references('id')->on('Courses')->cascadeOnDelete()->cascadeOnupdate();
            $table->foreignId('invitor_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnupdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Course_invitations');
    }
};
