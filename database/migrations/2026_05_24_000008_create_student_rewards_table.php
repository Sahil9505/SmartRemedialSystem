<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('points')->default(0);
            $table->string('badge', 100)->default('Bronze Learner Badge');
            $table->unsignedInteger('streak')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_rewards');
    }
};