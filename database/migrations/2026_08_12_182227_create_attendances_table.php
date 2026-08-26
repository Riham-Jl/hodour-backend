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
        Schema::create('Attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('Courses' , 'id')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members' , 'id')->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('Sessions' , 'id')->cascadeOnDelete();
            $table->boolean('attendance')->default(false);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Attendances');
    }
};
