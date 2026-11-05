<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'dining_table_id',
        'status',
        'total',
        'notes',
        'payment_method',
        'waiter_called',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'waiter_called' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

