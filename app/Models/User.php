<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getAuthIdentifierName()
    {
        return 'username';
    }

    /**
     * Buat user default otomatis jika belum ada user di database.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
        });

        if (self::count() === 0) {
            self::create([
                'username' => 'admin',
                'password' => '12345', // otomatis di-hash karena casts()
            ]);
        }
    }
}
