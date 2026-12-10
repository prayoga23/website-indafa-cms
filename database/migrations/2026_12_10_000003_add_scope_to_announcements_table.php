<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            if (!Schema::hasColumn('announcements', 'faculty_id')) {
                $table->unsignedBigInteger('faculty_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('announcements', 'study_program_id')) {
                $table->unsignedBigInteger('study_program_id')->nullable()->after('faculty_id');
            }
            if (!Schema::hasColumn('announcements', 'unit_code')) {
                $table->string('unit_code', 50)->nullable()->after('study_program_id');
            }
            if (!Schema::hasColumn('announcements', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('unit_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            foreach (['user_id', 'unit_code', 'study_program_id', 'faculty_id'] as $col) {
                if (Schema::hasColumn('announcements', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
