<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $fillable = [
        'title', 
        'slug', 
        'content', 
        'featured_image', 
        'template', 
        'status', 
        'meta_title', 
        'meta_description'
    ];

    // İçerik sütununu JSON (Array) olarak tutacağımızı Laravel'e bildiriyoruz
    protected $casts = [
        'content' => 'array', 
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function translationFor(?string $locale = null): self
    {
        $locale ??= current_locale();
        $translation = $this->relationLoaded('translations')
            ? $this->translations->firstWhere('locale', $locale)
            : $this->translations()->where('locale', $locale)->first();

        if (!$translation) return $this;

        $localized = $this->replicate();
        $localized->{$localized->getKeyName()} = $this->getKey();
        $localized->exists = $this->exists;
        foreach (['title', 'slug', 'content', 'meta_title', 'meta_description'] as $field) {
            if ($translation->{$field} !== null && $translation->{$field} !== '') {
                $localized->{$field} = $translation->{$field};
            }
        }
        return $localized;
    }
}
