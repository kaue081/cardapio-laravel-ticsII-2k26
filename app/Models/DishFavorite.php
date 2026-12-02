<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DishFavorite extends Model
{
    protected $fillable = [
        'user_id',
        'dish_id',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dish()
    {
        return $this->belongsTo(Dish::class);
    }
}
