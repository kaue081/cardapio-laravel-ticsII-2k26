<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'is_available',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_available' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKitchen(): bool
    {
        return $this->role === 'kitchen';
    }

    public function isWaiter(): bool
    {
        return $this->role === 'waiter';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrador',
            'kitchen' => 'Cozinha',
            'waiter' => 'Garçom',
            default => 'Cliente',
        };
    }

    public function reservedTable()
    {
        return $this->hasOne(DiningTable::class, 'reserved_by_user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function favoriteDishes()
    {
        return $this->hasMany(DishFavorite::class);
    }

    public function dishReviews()
    {
        return $this->hasMany(DishReview::class);
    }
}
