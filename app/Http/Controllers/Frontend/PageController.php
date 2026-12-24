<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ManagedForm;
use App\Models\Page;
use App\Models\PageTranslation;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        $locale = current_locale();
        $page = Page::with('translations')->where('slug', $slug)->first();
        if (!$page && $locale !== (string) setting('language_default', 'tr')) {
            $translation = PageTranslation::where('locale', $locale)->where('slug', $slug)->first();
            $page = $translation?->page()->with('translations')->first();
        }
        $form = ManagedForm::where('slug', $slug)->where('is_active', true)->first();
        if (!$page) {
            if ($form) return view('frontend.forms.show', compact('form'));
            abort(404);
        }
        if ($page->status !== 'published') abort(404);
        $page = $page->translationFor($locale);
        $viewName = 'frontend.pages.'.$page->template;
        if (!view()->exists($viewName)) $viewName = 'frontend.pages.default';

        // Form aynı slug ile yönetiliyorsa mevcut sayfa içeriği korunur; şablon formu uygun yere ekler.
        $form = $form && $form->slug === $page->slug ? $form : null;
        return view($viewName, compact('page', 'form'));
    }
}
