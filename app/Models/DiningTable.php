<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiningTable extends Model
{
    protected $fillable = [
        'number',
        'name',
        'capacity',
        'location',
        'location_reference',
        'qr_token',
        'status',
        'reserved_by_user_id',
        'reserved_at',
        'guests_count',
        'reservation_notes',
    ];

    protected $casts = [
        'reserved_at' => 'datetime',
    ];

    public function reservedBy()
    {
        return $this->belongsTo(User::class, 'reserved_by_user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function photos()
    {
        return $this->hasMany(DiningTablePhoto::class);
    }

    public function getQrCodeDataAttribute(): string
    {
        return url('/mesa/' . $this->qr_token);
    }

    public function getQrCodeImageUrlAttribute(): string
    {
        $payload = urlencode(url('/mesa/' . $this->qr_token));
        return "https://api.qrserver.com/v1/create-qr-code/?size=240x240&color=006241&bgcolor=ffffff&margin=10&data={$payload}";
    }
}

