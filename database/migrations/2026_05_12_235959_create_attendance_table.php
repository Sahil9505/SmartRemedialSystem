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
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->integer('total_classes')->default(0);
            $table->integer('attended_classes')->default(0);
            $table->decimal('attendance_percentage', 5, 2)->default(0);
            $table->string('attendance_status')->default('Good'); // Excellent, Good, Needs Improvement, Critical
            $table->date('recorded_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Create unique index to prevent duplicate attendance records for the same student-subject combination per month
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->unique(['student_id', 'subject_id', 'recorded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
