<?php

namespace App\Models;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Pitch extends Model implements HasMedia
{
    use InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'name' => 'string',
        'is_published' => 'boolean',
    ];

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 1080, 1578)
            ->keepOriginalImageFormat()
            ->performOnCollections('crest');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('crest')
            ->singleFile();
    }

    public function Teams()
    {
        return $this->hasMany(Team::class);
    }

    public function scopeIsPublished($query)
    {
        $query->where('is_published', true);
    }
}
