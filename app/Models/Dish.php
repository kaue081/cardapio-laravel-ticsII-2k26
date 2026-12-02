<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'prep_time',
        'image_url',
        'tags',
        'featured',
        'available',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function favorites()
    {
        return $this->hasMany(DishFavorite::class);
    }

    public function reviews()
    {
        return $this->hasMany(DishReview::class);
    }
}

