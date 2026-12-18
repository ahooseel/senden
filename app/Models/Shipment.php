<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    /** @use HasFactory<\Database\Factories\ShipmentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tracking_code',
        'sender_name',
        'sender_phone',
        'receiver_name',
        'receiver_phone',
        'pickup_address',
        'delivery_address',
        'item_name',
        'weight_kg',
        'shipping_fee',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
