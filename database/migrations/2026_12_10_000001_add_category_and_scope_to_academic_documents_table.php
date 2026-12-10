<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('academic_documents', 'category_title')) {
                $table->string('category_title')->nullable()->after('name');
            }
            if (!Schema::hasColumn('academic_documents', 'target_scope')) {
                $table->string('target_scope', 100)->default('global')->after('year');
            }
            if (!Schema::hasColumn('academic_documents', 'target_section')) {
                $table->string('target_section', 50)->default('dokumen')->after('target_scope');
            }
            if (!Schema::hasColumn('academic_documents', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('target_section');
            }
        });
    }

    public function down(): void
    {
        Schema::table('academic_documents', function (Blueprint $table) {
            foreach (['user_id', 'target_section', 'target_scope', 'category_title'] as $col) {
                if (Schema::hasColumn('academic_documents', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
