<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // Toplu veri atamasına (Mass Assignment) izin verdiğimiz sütunlar
    protected $fillable = ['group', 'key', 'value'];
}