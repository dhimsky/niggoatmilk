<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'slug',
        'excerpt',
        'content',
        'cover_image',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (blank($post->slug)) {
                $post->slug = Str::slug($post->title);
            }

            $original = $post->slug;
            $i = 1;
            while (
                static::query()
                    ->where('slug', $post->slug)
                    ->when($post->exists, fn ($q) => $q->whereKeyNot($post->getKey()))
                    ->exists()
            ) {
                $post->slug = $original.'-'.(++$i);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function coverImageUrl(): string
    {
        return $this->cover_image
            ? asset('public/storage/'.$this->cover_image)
            : asset('assets/images/blog/blog-1.jpg');
    }
}
