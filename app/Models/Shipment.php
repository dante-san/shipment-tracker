<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'sender_name',
        'sender_address',
        'receiver_name',
        'receiver_address',
        'destination_city',
        'status',
        'shipment_date',
    ];

    protected $casts = [
        'shipment_date' => 'date',
    ];

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusLog::class)->orderBy('created_at', 'asc');
    }
}
