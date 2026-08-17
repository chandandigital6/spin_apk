<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Game extends Model
{
    protected $guarded = ['id'];


    protected $casts = [
    'rating' => 'decimal:1',
    'signup_bonus_amount' => 'decimal:2',
    'apk_size_bytes' => 'integer',

    'is_featured' => 'boolean',
    'is_active' => 'boolean',
    'sort_order' => 'integer',

    'published_at' => 'datetime',
];

     /*
    |--------------------------------------------------------------------------
    | Route Key
    |--------------------------------------------------------------------------
    */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'is_active',
            true
        );
    }

    public function scopeFeatured(
        Builder $query
    ): Builder {
        return $query->where(
            'is_featured',
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Icon URL
    |--------------------------------------------------------------------------
    */

    public function getIconUrlAttribute(): ?string
    {
        if (!$this->icon) {
            return null;
        }

        if (
            Str::startsWith(
                $this->icon,
                [
                    'http://',
                    'https://',
                ]
            )
        ) {
            return $this->icon;
        }

        return asset(
            'storage/' . $this->icon
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APK URL
    |--------------------------------------------------------------------------
    */

    public function getApkUrlAttribute(): ?string
    {
        if (!$this->apk_path) {
            return null;
        }

        return asset(
            'storage/' . $this->apk_path
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Download / Install URL
    |--------------------------------------------------------------------------
    */

    public function getInstallUrlAttribute(): ?string
    {
        if (
            $this->distribution_type ===
            'play_store'
        ) {
            return $this->play_store_url;
        }

        return $this->apk_url;
    }

    /*
    |--------------------------------------------------------------------------
    | Button Text
    |--------------------------------------------------------------------------
    */

    public function getInstallButtonTextAttribute(): string
    {
        if (
            $this->distribution_type ===
            'play_store'
        ) {
            return 'Get on Play Store';
        }

        return 'Download APK';
    }

    /*
    |--------------------------------------------------------------------------
    | APK Size
    |--------------------------------------------------------------------------
    */

    public function getFormattedApkSizeAttribute(): string
    {
        if (!$this->apk_size_bytes) {
            return $this->distribution_type === 'play_store'
                ? 'Play Store'
                : '—';
        }

        $bytes = (int) $this->apk_size_bytes;

        if ($bytes >= 1073741824) {
            return number_format(
                $bytes / 1073741824,
                2
            ) . ' GB';
        }

        if ($bytes >= 1048576) {
            return number_format(
                $bytes / 1048576,
                2
            ) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format(
                $bytes / 1024,
                2
            ) . ' KB';
        }

        return $bytes . ' Bytes';
    }

    /*
    |--------------------------------------------------------------------------
    | Signup Bonus
    |--------------------------------------------------------------------------
    */

    public function getFormattedSignupBonusAttribute(): string
    {
        if (
            $this->signup_bonus_amount === null
        ) {
            return '₹0';
        }

        return '₹' . number_format(
            (float) $this->signup_bonus_amount,
            0
        );
    }
}
