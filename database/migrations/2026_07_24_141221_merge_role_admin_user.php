<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pembeli', 'penjual', 'user') NOT NULL DEFAULT 'user'");

        DB::statement("UPDATE users SET role = 'user' WHERE role IN ('pembeli', 'penjual')");

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pembeli', 'penjual', 'user') NOT NULL DEFAULT 'user'");

        DB::statement("UPDATE users SET role = 'pembeli' WHERE role = 'user'");

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pembeli', 'penjual') NOT NULL DEFAULT 'pembeli'");
    }
};
