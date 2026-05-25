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
        Schema::create('student_performance_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('overall_attendance_percentage', 5, 2)->default(0);
            $table->decimal('overall_marks_percentage', 5, 2)->default(0);
            $table->decimal('gpa', 3, 2)->default(0);
            $table->string('attendance_status')->default('Good'); // Excellent, Good, Needs Improvement, Critical
            $table->string('performance_category')->default('Average'); // Excellent Performer, Good Performer, Average, Needs Improvement, Slow Learner
            $table->integer('weak_subjects_count')->default(0);
            $table->integer('strong_subjects_count')->default(0);
            $table->decimal('performance_trend', 5, 2)->default(0); // percentage change from last period
            $table->boolean('is_slow_learner')->default(false);
            $table->boolean('requires_remedial')->default(false);
            $table->date('last_updated_at');
            $table->timestamps();
        });

        Schema::table('student_performance_summaries', function (Blueprint $table) {
            $table->index('student_id');
            $table->index('performance_category');
            $table->index('is_slow_learner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_performance_summaries');
    }
};
