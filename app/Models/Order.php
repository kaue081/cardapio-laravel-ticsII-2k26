<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'dining_table_id',
        'waiter_id',
        'status',
        'total',
        'notes',
        'payment_method',
        'waiter_called',
        'delivery_notified',
        'delivery_notified_at',
        'delivered_at',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'waiter_called' => 'boolean',
        'delivery_notified' => 'boolean',
        'delivery_notified_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function waiter()
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }

    public function waiterDeclines()
    {
        return $this->hasMany(OrderWaiterDecline::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

