<?php
use App\Http\Controllers\Admin\SliderController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('admin/sliders')->name('admin.sliders.')->group(function () {
    Route::get('/', [SliderController::class, 'index'])->name('index');
    Route::post('/', [SliderController::class, 'store'])->name('store');
    Route::put('/{slider}', [SliderController::class, 'update'])->name('update');
    Route::delete('/{slider}', [SliderController::class, 'destroy'])->name('destroy');
    Route::post('/{slider}/slides', [SliderController::class, 'addSlide'])->name('slides.store');
    Route::delete('/{slider}/slides/{slide}', [SliderController::class, 'deleteSlide'])->name('slides.destroy');
    Route::post('/{slider}/reorder', [SliderController::class, 'reorder'])->name('reorder');
});
