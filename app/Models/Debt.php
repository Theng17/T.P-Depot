<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Debt extends Model
{
    protected $fillable = [
        'debt_code', 'debtor_type', 'debtor_id', 'sale_id', 'purchase_id',
        'direction', 'original_amount', 'paid_amount', 'remaining_amount',
        'due_date', 'aging_days', 'aging_bucket', 'status', 'note',
    ];

    protected $casts = [
        'original_amount'  => 'decimal:2',
        'paid_amount'      => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'due_date'         => 'date',
        'aging_days'       => 'integer',
    ];

    public function debtor(): MorphTo { return $this->morphTo(); }
    public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
    public function purchase(): BelongsTo { return $this->belongsTo(Purchase::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }

    public function scopeReceivable($q) { return $q->where('direction', 'receivable'); }
    public function scopePayable($q)    { return $q->where('direction', 'payable'); }
    public function scopeActive($q)     { return $q->whereIn('status', ['active', 'partial', 'overdue']); }
}