<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'location'];

    public function items()
    {
        // Menüye ait ana linkleri sırasıyla getirir
        return $this->hasMany(MenuItem::class)->whereNull('parent_id')->orderBy('order');
    }
}