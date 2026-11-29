<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = ['title', 'slug', 'client', 'category', 'completed_on', 'role', 'duration', 'summary', 'intro', 'content', 'tags',
        'quote', 'quote_author', 'quote_role', 'cover_media_id', 'gallery', 'project_url', 'position', 'is_featured', 'status'];

    protected function casts(): array
    {
        return ['gallery' => 'array', 'tags' => 'array', 'is_featured' => 'boolean', 'completed_on' => 'date'];
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMetadata::class, 'seoable', 'seoable_type', 'seoable_id');
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published');
    }

    public function getCategorySlugAttribute(): string
    {
        return Str::slug((string) $this->category) ?: 'other';
    }

    public function getContentHtmlAttribute(): string
    {
        return \App\Support\Html::clean($this->content);
    }

    public function path(): string
    {
        return '/portfolio/' . $this->slug;
    }

    /** @return \Illuminate\Support\Collection<int, Media> gallery images in the saved order */
    public function galleryMedia()
    {
        $ids = array_values(array_filter((array) $this->gallery));
        $found = Media::whereIn('id', $ids)->get()->keyBy('id');

        return collect($ids)->map(fn ($id) => $found[$id] ?? null)->filter()->values();
    }
}
