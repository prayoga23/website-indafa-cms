<?php

use Database\Seeders\RandomLecturerSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        RandomLecturerSeeder::seedAll();
    }

    public function down(): void
    {
        // Do not delete user-managed lecturers on rollback.
    }
};
