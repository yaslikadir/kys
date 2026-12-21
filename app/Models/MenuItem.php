<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    protected $fillable = ['menu_id', 'title', 'icon_html', 'hide_title', 'css_class', 'url', 'target', 'order', 'parent_id'];

    // Alt menüleri (dropdown) getirir
    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }

    /**
     * AKILLI URL FORMATLAYICI (Accessor)
     * Kullanıcı linki eksik girse bile sistem doğru formata sokar.
     */
    public function getUrlAttribute($value)
    {
        // Boşsa veya sadece # girilmişse dokunma
        if (empty($value) || $value === '#') {
            return $value;
        }

        // Eğer link http://, https://, /, mailto: veya tel: ile BAŞLAMIYORSA müdahale edelim
        if (!Str::startsWith($value, ['http://', 'https://', '/', 'mailto:', 'tel:'])) {
            
            // Eğer yazılan metnin içinde nokta varsa (örn: dys.akademicevre.com) bu bir dış linktir. Başına https:// ekle.
            if (Str::contains($value, '.')) {
                return 'https://' . $value;
            }
            
            // Eğer nokta yoksa (örn: iletisim, hakkimizda) bu bir site içi linktir. Başına / ekle.
            return '/' . $value;
        }

        return $value;
    }
}