<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommended_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('resource_name');
            $table->string('resource_type', 50);
            $table->string('subject');
            $table->string('difficulty', 50);
            $table->string('learning_style', 100);
            $table->timestamps();

            $table->index(['student_id', 'subject']);
            $table->index(['student_id', 'learning_style']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommended_resources');
    }
};