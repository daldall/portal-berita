<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'slug',
        'meta_description',
        'content',
        'thumbnail',
        'category_id',
        'user_id',
        'status',
        'published_at',
        'views',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    protected static function booted()
    {
        static::saving(function ($news) {
            if (empty($news->slug)) {
                $slugCandidate = Str::slug($news->title);
                $count = static::where('slug', 'LIKE', "{$slugCandidate}%")
                    ->where('id', '!=', $news->id ?? 0)
                    ->count();
                $news->slug = $count ? "{$slugCandidate}-" . ($count + 1) : $slugCandidate;
            }

            if (empty($news->meta_description) && !empty($news->content)) {
                $cleanText = trim(strip_tags($news->content));
                $news->meta_description = Str::limit($cleanText, 155, '...');
            }

            if ($news->status === 'published' && empty($news->published_at)) {
                $news->published_at = now();
            }
        });

        static::saved(function () {
            static::clearNewsCaches();
        });

        static::deleted(function () {
            static::clearNewsCaches();
        });
    }

    public static function clearNewsCaches(): void
    {
        Cache::forget('home_lead_article');
        Cache::forget('home_wire_articles');
        Cache::forget('home_categories_articles');
        Cache::forget('home_popular_articles');
        Cache::forget('site_active_categories');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'news_tag');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'news_id')->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopePopular($query, int $limit = 5)
    {
        return $query->published()->orderBy('views', 'desc')->limit($limit);
    }

    public function getEstimatedReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->content));
        return max(1, (int) ceil($words / 200));
    }
}
