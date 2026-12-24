<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'featured_image', 'status',
        'published_at', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(PostCategory::class, 'post_category')->withTimestamps();
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PostTranslation::class);
    }

    public function translationFor(?string $locale = null): self
    {
        $locale ??= current_locale();
        $translation = $this->relationLoaded('translations')
            ? $this->translations->firstWhere('locale', $locale)
            : $this->translations()->where('locale', $locale)->first();

        if (!$translation) return $this;

        $localized = $this->replicate();
        $localized->exists = $this->exists;
        foreach (['title', 'slug', 'excerpt', 'content', 'meta_title', 'meta_description'] as $field) {
            if ($translation->{$field} !== null && $translation->{$field} !== '') {
                $localized->{$field} = $translation->{$field};
            }
        }
        return $localized;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }
}
