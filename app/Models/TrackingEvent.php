<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingEvent extends Model
{
    use HasFactory;

    /**
     * Nama tabel database.
     */
    protected $table = 'tracking_events';

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'shipment_id',
        'status',
        'location_id',
        'latitude',
        'longitude',
        'description',
        'created_by',
        'event_timestamp',
    ];

    /**
     * Konversi tipe data.
     */
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'event_timestamp' => 'datetime',
    ];

    /**
     * Relasi ke data pengiriman.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    /**
     * Relasi ke lokasi pelacakan.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    /**
     * Relasi ke pengguna yang membuat tracking event.
     * Digunakan oleh TrackingEventController API.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi lama ke pengguna yang membuat riwayat.
     * Dipertahankan agar kode sebelumnya tetap kompatibel.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
