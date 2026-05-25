<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('remedial_supports', function (Blueprint $table) {
            $table->string('student_attachment_path')->nullable()->after('resource_path');
        });
    }

    public function down(): void
    {
        Schema::table('remedial_supports', function (Blueprint $table) {
            $table->dropColumn('student_attachment_path');
        });
    }
};