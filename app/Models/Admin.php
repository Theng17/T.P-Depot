<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admin extends Model
{
    protected $fillable = [
        'user_id', 'admin_code', 'access_level',
        'department', 'can_write_off', 'can_set_credit', 'hired_date', 'note',
    ];

    protected $casts = [
        'can_write_off'  => 'boolean',
        'can_set_credit' => 'boolean',
        'hired_date'     => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}