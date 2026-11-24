<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AdSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slot_key',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function ($slot) {
            Cache::forget('ad_slot_' . $slot->slot_key);
        });

        static::deleted(function ($slot) {
            Cache::forget('ad_slot_' . $slot->slot_key);
        });
    }

    public static function getSlot(string $key): ?self
    {
        return Cache::remember('ad_slot_' . $key, 3600, function () use ($key) {
            return static::where('slot_key', $key)->first();
        });
    }
}
