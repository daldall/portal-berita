<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Categories extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $fillable = ['name', 'slug', 'description'];

    protected static function booted()
    {
        static::saving(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
            Cache::forget('site_active_categories');
            Cache::forget('home_categories_articles');
        });

        static::deleted(function () {
            Cache::forget('site_active_categories');
            Cache::forget('home_categories_articles');
        });
    }

    public function news()
    {
        return $this->hasMany(News::class, 'category_id');
    }

    public function publishedNews()
    {
        return $this->hasMany(News::class, 'category_id')
            ->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->latest('published_at');
    }
}
