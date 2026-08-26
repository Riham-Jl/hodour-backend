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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnupdate()->nullable();
            $table->foreignId('course_id')->nullable(true)->references('id')->on('Courses')->cascadeOnDelete()->cascadeOnupdate();
            $table->string('type')->nullable(true);
            $table->string('title')->nullable(true);
            $table->string('body')->nullable(true);
            $table->json('data')->nullable(true);
            $table->boolean('is_read')->default(false);
            $table->boolean('is_critical')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
