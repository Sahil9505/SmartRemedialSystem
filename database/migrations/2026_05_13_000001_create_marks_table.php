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
        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
            $table->decimal('marks_obtained', 6, 2)->default(0);
            $table->decimal('max_marks', 6, 2)->default(100);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->string('grade')->nullable(); // A, B, C, D, F
            $table->string('performance_category')->default('Average'); // Excellent, Good, Average, Needs Improvement, Slow Learner
            $table->date('recorded_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Index for quick filtering
        Schema::table('marks', function (Blueprint $table) {
            $table->index(['student_id', 'recorded_at']);
            $table->index(['subject_id', 'recorded_at']);
            $table->unique(['student_id', 'subject_id', 'exam_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};
