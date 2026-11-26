<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiningTablePhoto extends Model
{
    protected $fillable = [
        'dining_table_id',
        'photo_url',
        'caption',
    ];

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }
}
