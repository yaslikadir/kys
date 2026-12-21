<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Slide extends Model
{
    protected $fillable = ['slider_id', 'type', 'image_path', 'title', 'caption', 'alt_text', 'link_url', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function slider(): BelongsTo { return $this->belongsTo(Slider::class); }
}

