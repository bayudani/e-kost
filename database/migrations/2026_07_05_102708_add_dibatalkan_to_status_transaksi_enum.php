<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status_transaksi ENUM(
            'Menunggu Pembayaran',
            'Menunggu Verifikasi',
            'Diverifikasi',
            'Diproses',
            'Selesai',
            'Dibatalkan'
        ) NOT NULL DEFAULT 'Menunggu Pembayaran'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status_transaksi ENUM(
            'Menunggu Pembayaran',
            'Menunggu Verifikasi',
            'Diverifikasi',
            'Diproses',
            'Selesai'
        ) NOT NULL DEFAULT 'Menunggu Pembayaran'");
    }
};
