<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DishReview extends Model
{
    protected $fillable = [
        'user_id',
        'dish_id',
        'rating',
        'comment',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'rating' => 'integer',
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
