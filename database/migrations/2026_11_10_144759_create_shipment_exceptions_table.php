<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel sudah dibuat oleh migrasi utama CargoTrace.
        if (Schema::hasTable('shipment_exceptions')) {
            return;
        }

        Schema::create('shipment_exceptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            $table->enum('exception_type', [
                'CUSTOMS_HOLD',
                'WEATHER_DELAY',
                'PORT_CONGESTION',
                'DAMAGED',
                'MISROUTED',
                'DOCUMENTATION_ISSUE',
            ]);

            $table->enum('severity', [
                'LOW',
                'MEDIUM',
                'HIGH',
            ]);

            $table->enum('status', [
                'OPEN',
                'INVESTIGATING',
                'RESOLVED',
            ])->default('OPEN');

            $table->text('description')->nullable();
            $table->timestamp('detected_at');
            $table->timestamp('resolved_at')->nullable();

            $table->foreignId('reported_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel karena tabel ini juga
        // dibuat oleh migrasi utama CargoTrace.
    }
};