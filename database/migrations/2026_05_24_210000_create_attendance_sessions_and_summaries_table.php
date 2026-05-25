<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('class_name')->nullable()->index();
            $table->date('date')->index();
            $table->unsignedInteger('total_students')->default(0);
            $table->timestamps();

            $table->unique(['subject_id', 'class_name', 'date']);
        });

        Schema::table('attendance_records', function (Blueprint $table) {
            $table->foreignId('attendance_session_id')
                ->nullable()
                ->after('id')
                ->constrained('attendance_sessions')
                ->nullOnDelete();
            $table->string('daily_status')->nullable()->after('attendance_status');
        });

        Schema::create('attendance_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('classes_attended')->default(0);
            $table->unsignedInteger('total_classes')->default(0);
            $table->decimal('attendance_percentage', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['student_id', 'subject_id']);
            $table->index('attendance_percentage');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_summaries');

        Schema::table('attendance_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('attendance_session_id');
            $table->dropColumn('daily_status');
        });

        Schema::dropIfExists('attendance_sessions');
    }
};
