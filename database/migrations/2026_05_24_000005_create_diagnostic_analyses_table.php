<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('diagnostic_analyses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->index();
            $table->unsignedBigInteger('subject_id')->nullable()->index();
            $table->string('subject')->nullable();
            $table->string('topic')->nullable();
            $table->decimal('score', 5, 2)->default(0);
            $table->string('strength_level')->nullable();
            $table->text('weakness_reason')->nullable();
            $table->text('suggested_intervention')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('diagnostic_analyses');
    }
};
