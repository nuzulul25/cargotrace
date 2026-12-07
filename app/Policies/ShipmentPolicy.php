<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    public function view(User $user, Shipment $shipment): bool
    {
        if (in_array($user->role, ['admin', 'operator'])) {
            return true;
        }

        return $user->role === 'customer' && $shipment->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'operator']);
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, ['admin', 'operator']);
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->role === 'admin';
    }
}