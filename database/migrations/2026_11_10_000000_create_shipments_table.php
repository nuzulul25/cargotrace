
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel shipments sudah dibuat oleh migration utama
        // 2026_01_01_000001_create_cargotrace_tables.php.
        // Karena itu tidak perlu membuat tabel yang sama lagi.
        if (Schema::hasTable('shipments')) {
            return;
        }
    }

    public function down(): void
    {
        // Jangan menghapus tabel shipments di sini,
        // karena tabel tersebut dimiliki migration utama.
    }
};
