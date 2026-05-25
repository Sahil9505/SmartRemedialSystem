<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(true)->after('password');
            $table->boolean('profile_completed')->default(false)->after('must_change_password');
            $table->date('date_of_birth')->nullable()->after('profile_completed');
            $table->string('section')->nullable()->after('class_name');
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->text('qualifications')->nullable()->after('department');
        });

        // Set existing users to active status with completed profile & password setup
        DB::table('users')->update([
            'must_change_password' => false,
            'profile_completed' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn('qualifications');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'must_change_password',
                'profile_completed',
                'date_of_birth',
                'section',
            ]);
        });
    }
};
