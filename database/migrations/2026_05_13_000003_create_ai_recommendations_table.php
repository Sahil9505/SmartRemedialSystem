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
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('recommendation_type'); // attendance, marks, weak_subject, improvement, etc.
            $table->text('title');
            $table->text('description');
            $table->text('action_steps')->nullable(); // JSON format for multiple action steps
            $table->decimal('priority_score', 5, 2)->default(50); // 0-100 priority level
            $table->string('status')->default('active'); // active, resolved, dismissed
            $table->foreignId('related_subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->date('generated_at');
            $table->date('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::table('ai_recommendations', function (Blueprint $table) {
            $table->index(['student_id', 'status']);
            $table->index(['generated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_recommendations');
    }
};
