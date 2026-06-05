<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'address',
        'next_of_kin',
        'password',
        'balance',
        'savings_amount',
        'savings_frequency',
        'is_admin',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
            'password'           => 'hashed',
            'balance'            => 'decimal:2',
            'savings_amount'     => 'decimal:2',
            'is_admin'           => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('type', 'deposit');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('type', 'withdrawal');
    }

    public function totalSuccessfulDeposits(): float
    {
        return (float) $this->transactions()
            ->where('type', 'deposit')
            ->where('status', 'success')
            ->sum('amount');
    }
}
