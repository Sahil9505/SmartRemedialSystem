<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('subject');
            $table->string('method');
            $table->string('resource')->nullable();
            $table->unsignedTinyInteger('confidence_score')->default(0);
            $table->timestamps();

            $table->index(['student_id', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_recommendations');
    }
};
