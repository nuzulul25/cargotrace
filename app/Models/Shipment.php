<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shipment_number',
        'customer_id',
        'carrier_id',
        'origin_id',
        'destination_id',
        'current_status',
        'cargo_type',
        'weight',
        'volume',
        'expected_departure',
        'expected_arrival',
        'estimated_arrival',
        'is_delayed',
    ];

    protected $casts = [
        'expected_departure' => 'datetime',
        'expected_arrival' => 'datetime',
        'estimated_arrival' => 'datetime',
        'is_delayed' => 'boolean',
        'weight' => 'decimal:2',
        'volume' => 'decimal:2',
    ];

    /**
     * Relasi ke customer pemilik pengiriman.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Relasi ke perusahaan ekspedisi.
     */
    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class, 'carrier_id');
    }

    /**
     * Relasi ke lokasi asal.
     */
    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    /**
     * Relasi ke lokasi tujuan.
     */
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    /**
     * Relasi ke seluruh riwayat pelacakan.
     */
    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class, 'shipment_id');
    }

    /**
     * Relasi ke seluruh kendala pengiriman.
     */
    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class, 'shipment_id');
    }

    /**
     * Relasi ke barang dalam pengiriman.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class, 'shipment_id');
    }

    /**
     * Relasi ke notifikasi pengiriman.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(CargoNotification::class, 'shipment_id');
    }
}
