<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Slider extends Model
{
    protected $fillable = ['name', 'slug', 'settings', 'is_active'];
    protected $casts = ['settings' => 'array', 'is_active' => 'boolean'];

    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class)->orderBy('sort_order');
    }

    public function getSetting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings ?? [], $key, $default);
    }

    public static function defaultSettings(): array
    {
        return [
            'type' => 'flex', 'width' => 700, 'height' => 300,
            'delay' => 3000, 'animationSpeed' => 600, 'effect' => 'slide',
            'autoPlay' => true, 'hoverPause' => true, 'navigation' => true,
            'keyboard' => true, 'touch' => true, 'infiniteLoop' => true,
            'fullWidth' => true, 'lazyLoad' => true, 'ariaLive' => true,
            'prevText' => 'Önceki', 'nextText' => 'Sonraki', 'theme' => 'default',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Slider $slider) {
            $slider->slug ??= Str::slug($slider->name);
            $slider->settings = array_replace(self::defaultSettings(), $slider->settings ?? []);
        });
    }
}
