<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('learning_style');
            $table->unsignedTinyInteger('attention_span')->default(0);
            $table->string('quiz_preference');
            $table->string('resource_preference');
            $table->string('recommended_method');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_profiles');
    }
};