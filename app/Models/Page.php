<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}