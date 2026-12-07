<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('shipment_exceptions')) {
            return;
        }

        Schema::table('shipment_exceptions', function (Blueprint $table) {
            if (!Schema::hasColumn('shipment_exceptions', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('shipment_exceptions', 'reported_by')) {
                $table->foreignId('reported_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('shipment_exceptions', 'status')) {
                $table->enum('status', [
                    'OPEN',
                    'INVESTIGATING',
                    'RESOLVED',
                ])->default('OPEN');
            }

            if (!Schema::hasColumn('shipment_exceptions', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable();
            }
        });

        // Salin isi notes lama ke description jika kolom notes tersedia.
        if (
            Schema::hasColumn('shipment_exceptions', 'notes') &&
            Schema::hasColumn('shipment_exceptions', 'description')
        ) {
            DB::table('shipment_exceptions')
                ->whereNull('description')
                ->update([
                    'description' => DB::raw('notes'),
                ]);
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data lama tetap aman.
    }
};