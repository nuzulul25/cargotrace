
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Tabel tracking_events sudah dibuat oleh:
         * 2026_01_01_000001_create_cargotrace_tables.php
         *
         * Migration ini tidak boleh membuat tabel duplikat.
         */
        if (Schema::hasTable('tracking_events')) {
            return;
        }

        // Struktur tabel utama dikelola oleh migration CargoTrace.
    }

    public function down(): void
    {
        /*
         * Jangan menghapus tabel tracking_events di sini.
         * Tabel tersebut dimiliki oleh migration utama.
         */
    }
};
