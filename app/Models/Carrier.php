<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    protected $fillable = [
        'code',
        'name',
        'contact_number',
        'status',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
