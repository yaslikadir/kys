<?php

use App\Http\Controllers\Backend\FormSubmissionController;
use App\Http\Controllers\Backend\ManagedFormController;
use App\Http\Controllers\Frontend\PublicFormController;
use Illuminate\Support\Facades\Route;

// Eski sayfa adreslerinin GET istekleri mevcut PageController'a düşer; bu POST alias'ları eski form action'larını da destekler.
foreach ([
    'iletisim' => 'contact',
    'musteri-sikayeti-bildirim-formu' => 'complaint',
    'anket' => 'survey',
] as $slug => $alias) {
    Route::post('/'.$slug, [PublicFormController::class, 'submit'])
        ->defaults('slug', $slug)
        ->middleware('throttle:8,1')
        ->name('public.forms.'.$alias.'.submit');
}

// Yeni formlar paylaşılabilir genel URL üzerinden açılır.
Route::get('/formlar/{slug}', [PublicFormController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('public.forms.show');
Route::post('/formlar/{slug}', [PublicFormController::class, 'submit'])
    ->where('slug', '[a-z0-9-]+')
    ->middleware('throttle:8,1')
    ->name('public.forms.submit');

// Form yönetimi ve yanıt gelen kutusu; uygulamanın diğer admin rotalarıyla aynı koruma.
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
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
