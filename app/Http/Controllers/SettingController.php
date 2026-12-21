<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // Tüm kurumsal ayar menülerimiz
    protected $tabs = [
        'genel'       => 'Genel Ayarlar',
        'firma'       => 'Site Kimliği',
        'iletisim'    => 'İletişim Bilgileri',
        'dil'         => 'Dil & Bölge',
        'tarih'       => 'Tarih & Saat',
        'eposta'      => 'E-posta',
        'seo'         => 'SEO',
        'sosyal'      => 'Sosyal Medya',
        'analytics'   => 'Analytics & İzleme',
        'guvenlik'    => 'Güvenlik',
        'kullanici'   => 'Kullanıcı & Yönetici',
        'bildirim'    => 'Bildirimler',
        'medya'       => 'Dosya & Medya',
        'cache'       => 'Cache & Performans',
        'kvkk'        => 'Yasal & KVKK',
        'bakim'       => 'Bakım Modu',
        'formlar'     => 'Formlar',
        'entegrasyon' => 'Entegrasyonlar',
        'sistem'      => 'Sistem',
        'log'         => 'Loglar & Audit',
        'gelistirici' => 'Geliştirici',
        'header_builder' => 'Header (Üst Kısım) Oluşturucu',
        'footer' => 'Footer (Alt Kısım) Ayarları',
    ];

    public function index($tab = 'genel')
    {
        if (!array_key_exists($tab, $this->tabs)) {
            abort(404);
        }

        $settings = Setting::where('group', $tab)->pluck('value', 'key')->toArray();
        $tabs = $this->tabs;

        // View dosyasının var olup olmadığını kontrol edelim (henüz açmadıklarımız hata vermesin)
        if (!view()->exists("backend.settings.{$tab}")) {
            return view('backend.settings.yapim-asamasinda', compact('tab', 'tabs'));
        }

        return view("backend.settings.{$tab}", compact('settings', 'tab', 'tabs'));
    }

    public function update(Request $request, $tab)
    {
        $data = $request->except(['_token']);

        foreach ($data as $key => $value) {
            // Eğer gelen veri bir diziyse (örn: Header Sütunları), onu JSON string'e çevir. Değilse normal kaydet.
            $finalValue = is_array($value) ? json_encode($value) : $value;

            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $finalValue, 'group' => $tab]
            );
        }

        // Cache temizliği
        \Illuminate\Support\Facades\Cache::forget('global_settings');

        return back()->with('success', $this->tabs[$tab] . ' başarıyla güncellendi!');
    }
}