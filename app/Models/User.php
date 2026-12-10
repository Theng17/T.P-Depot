<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'created_by',
        'phone',
        'avatar',
        'is_active',
        'last_login_at',
        'failed_login_attempts',
        'locked_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    public function isLocked(): bool
    {
        if (!$this->locked_at) {
            return false;
        }

        // Locks auto-expire after 1 day — self-heal on check.
        if ($this->locked_at->lt(now()->subDay())) {
            $this->update(['locked_at' => null, 'failed_login_attempts' => 0]);
            return false;
        }

        return true;
    }

    // ===== Relationships =====
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function createdUsers(): HasMany
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }

    public function stockKeeper(): HasOne
    {
        return $this->hasOne(StockKeeper::class);
    }

    public function cashier(): HasOne
    {
        return $this->hasOne(Cashier::class);
    }

    // ===== Role helpers =====
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStockKeeper(): bool
    {
        return $this->role === 'stock_keeper';
    }

    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }
}