<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PlayerActivity extends Model
{
    protected $guarded = ['id'];
 protected $casts = [
        'amount' => 'decimal:2',
        'is_online' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'occurred_at' => 'datetime',
    ];

    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'is_active',
            true
        );
    }

    public function getFormattedAmountAttribute(): string
    {
        return '₹' . number_format(
            (float) $this->amount,
            0
        );
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(
            mb_substr(
                $this->player_name,
                0,
                1
            )
        );
    }

}

