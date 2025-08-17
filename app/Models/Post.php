<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Post extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    use HasSlug;

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    protected $fillable = [
        // "image",
        "title",
        "slug",
        "content",
        "category_id",
        "user_id",
        "published_at",
    ];

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->width(400);
        $this
            ->addMediaConversion('large')
            ->width(1200);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('default')
            ->singleFile();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function claps()
    {
        return $this->hasMany(Clap::class);
    }

    public function readTime($wordPerMinute = 200)
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = ceil($words / $wordPerMinute);
        $number = $minutes < 1 ? 1 : $minutes;
        return $number . ' min read';
    }


    public function imageURL($convertionName = '')
    {
        $media = $this->getFirstMedia();
        if (!$media) {
            return null;
        }
        if ($media->hasGeneratedConversion($convertionName)) {
            return $media->getUrl($convertionName);
        }
        return $media->getUrl();
    }
}
