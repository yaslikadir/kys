<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Backend\PostCategoryController as BackendPostCategoryController;
use App\Http\Controllers\Backend\PostController as BackendPostController;
use App\Http\Controllers\Backend\FormSubmissionController;
use App\Http\Controllers\Backend\ManagedFormController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\PublicFormController;
use Illuminate\Support\Facades\Route;

// ========================================================
// 1. FRONTEND ROTALARI (Ziyaretçi Ekranı)
// ========================================================

// Dil seçici: mevcut URL'leri bozmadan seçimi session ve cookie'de saklar.
Route::get('/dil/{locale}', function (\Illuminate\Http\Request $request, string $locale) {
    abort_unless(in_array($locale, active_locales(), true), 404);

    session(['kyslab_locale' => $locale]);
    $target = (string) $request->query('redirect', url('/'));
    $parsed = parse_url($target);
    if (($parsed['host'] ?? $request->getHost()) !== $request->getHost()) {
        $target = url('/');
    }

    return redirect()->to($target)->cookie('kyslab_locale', $locale, 60 * 24 * 365);
})->where('locale', '[a-z]{2}')->name('locale.switch');

// Site açılır açılmaz ana sayfa çalışır.
Route::get('/', function () {
    return view('home');
})->name('home');

// Üst menü bağlantıları
Route::get('/hakkimizda', function () { return view('home'); });
Route::get('/faaliyetler', function () { return view('home'); });
Route::get('/yatirimci-iliskileri', function () { return view('home'); });
Route::get('/surdurulebilirlik', function () { return view('home'); });

// Haberler bağlantısını Yazılar arşivine bağla.
Route::get('/haberler', [BlogController::class, 'index'])->name('blog.news');
Route::get('/sifir-atik', function () { return view('home'); });
Route::get('/atik-kodlari', function () { return 'Atık Kodu Sorgulama Sonuçları'; });

// Var olan üç form adresinin GET istekleri PageController'a düşer; POST alias'ları eski form action'larını da destekler.
foreach ([
    'iletisim' => 'contact',
    'musteri-sikayeti-bildirim-formu' => 'complaint',
    'anket' => 'survey',
] as $formSlug => $formAlias) {
    Route::post('/'.$formSlug, [PublicFormController::class, 'submit'])
        ->defaults('slug', $formSlug)
        ->middleware('throttle:8,1')
        ->name('public.forms.'.$formAlias.'.submit');
}

// Sonradan oluşturulan formlar için paylaşılabilir genel adres.
Route::get('/formlar/{slug}', [PublicFormController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('public.forms.show');
Route::post('/formlar/{slug}', [PublicFormController::class, 'submit'])->where('slug', '[a-z0-9-]+')->middleware('throttle:8,1')->name('public.forms.submit');

// Yazılar arşivi, kategori sayfaları ve yazı detayları.
// Bu rotalar genel /{slug} sayfa rotasından önce tanımlanmalıdır.
Route::prefix('yazilar')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/kategori/{category:slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

// ========================================================
// 2. BACKEND (YÖNETİM PANELİ) ROTALARI
// ========================================================

// Tüm admin rotaları oturum açmış ve e-posta doğrulaması tamamlanmış kullanıcılar içindir.
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {

    // Panel Ana Sayfası (URL: site.com/admin/dashboard)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Site Ayarları (URL: site.com/admin/ayarlar)
    Route::get('/ayarlar/{tab?}', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/ayarlar/{tab}', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/ayarlar/sistem/cache-temizle', [SettingController::class, 'clearSystemCache'])->name('settings.system.cache');
    Route::post('/ayarlar/sistem/storage-link', [SettingController::class, 'createStorageLink'])->name('settings.system.storage-link');
    Route::post('/ayarlar/log/audit-temizle', [SettingController::class, 'clearAuditLog'])->name('settings.log.audit-clear');
    Route::post('/ayarlar/log/teknik-temizle', [SettingController::class, 'clearTechnicalLog'])->name('settings.log.technical-clear');
    Route::post('/ayarlar/bildirim/test', [SettingController::class, 'testMail'])->name('settings.mail.test');
    Route::post('/ayarlar/kullanici/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::patch('/ayarlar/kullanici/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::patch('/ayarlar/kullanici/users/{user}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggle'])->name('admin.users.toggle');
    Route::delete('/ayarlar/kullanici/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');

    // Profil Ayarları (URL: site.com/admin/profile)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Görünüm & Menüler
    Route::get('/menuler', [MenuController::class, 'index'])->name('menus.index');
    Route::post('/menuler/grup-ekle', [MenuController::class, 'storeMenu'])->name('menus.store');
    Route::post('/menuler/link-ekle', [MenuController::class, 'storeItem'])->name('menus.item.store');
    Route::put('/menuler/link-guncelle/{id}', [MenuController::class, 'updateItem'])->name('menus.item.update');
    Route::delete('/menuler/link-sil/{id}', [MenuController::class, 'destroyItem'])->name('menus.item.destroy');
    Route::post('/menuler/siralama-guncelle', [MenuController::class, 'updateOrder'])->name('menus.order.update');

    // Ortam Kütüphanesi
    Route::resource('media', \App\Http\Controllers\Backend\MediaController::class)
        ->except(['create', 'show', 'edit', 'update']);
    Route::get('media-api', [\App\Http\Controllers\Backend\MediaController::class, 'apiList'])->name('media.api');

    // Sayfalar Modülü
    Route::match(['get', 'post', 'put'], 'pages/{page}/translation/{locale}/clone', [\App\Http\Controllers\Backend\PageController::class, 'cloneTranslation'])->name('pages.translation.clone');
    Route::resource('pages', \App\Http\Controllers\Backend\PageController::class);

    // Yazılar modülü: resim upload dahil mevcut admin auth + verified korumasını kullanır.
    Route::post('posts/media', [BackendPostController::class, 'uploadInlineImage'])->name('posts.media.upload');
    Route::resource('posts', BackendPostController::class)->except(['show']);
    Route::resource('post-categories', BackendPostCategoryController::class)->except(['show']);

    // WP Forms benzeri form builder ve gelen yanıt kutusu.
    Route::resource('forms', ManagedFormController::class)->except(['show']);
    Route::get('forms/{form}/submissions', [FormSubmissionController::class, 'indexForForm'])->name('forms.submissions');
    Route::get('form-submissions', [FormSubmissionController::class, 'index'])->name('form-submissions.index');
    Route::get('form-submissions/{submission}', [FormSubmissionController::class, 'show'])->name('form-submissions.show');
    Route::patch('form-submissions/{submission}', [FormSubmissionController::class, 'update'])->name('form-submissions.update');
    Route::post('form-submissions/{submission}/resend', [FormSubmissionController::class, 'resend'])->name('form-submissions.resend');
    Route::post('form-submissions/{submission}/resend-autoresponder', [FormSubmissionController::class, 'resendAutoresponder'])->name('form-submissions.resend-autoresponder');
    Route::get('form-submissions/{submission}/attachments/{index}', [FormSubmissionController::class, 'downloadAttachment'])->name('form-submissions.attachments.download');
    Route::delete('form-submissions/{submission}', [FormSubmissionController::class, 'destroy'])->name('form-submissions.destroy');
});

require __DIR__.'/auth.php';

// ========================================================
// 3. DİNAMİK SAYFA ROTASI (CATCH-ALL)
// ========================================================
// En altta kalmalı; üstteki /yazilar, /formlar ve diğer özel rotaları yakalamamalıdır.
Route::get('/{slug}', [\App\Http\Controllers\Frontend\PageController::class, 'show'])
    ->name('frontend.page.show');
