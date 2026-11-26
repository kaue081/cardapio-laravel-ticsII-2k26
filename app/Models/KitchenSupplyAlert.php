<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenSupplyAlert extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'item_name',
        'notes',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
