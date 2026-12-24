<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function index()
    {
        // Sayfaları en son eklenenden geriye doğru sırala
        $pages = Page::orderBy('id', 'desc')->get();
        return view('backend.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('backend.pages.create', ['pageVideos' => $this->pageVideoLibrary(), 'translations' => collect()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content.*.data.slides.*.video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
            'content.*.data.video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
            'content.*.data.columns.*.blocks.*.data.video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
        ]);

        $data = $request->except(['_token', 'featured_image']);
        $content = $request->input('content', []);
        $data['content'] = $this->storePageVideoUploads($request, is_array($content) ? $content : []);
        
        // Kullanıcı özel bir slug (URL) girmediyse, başlıktan otomatik üret
        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);

        // Öne çıkan görsel yükleme işlemi
        if ($request->hasFile('featured_image')) {
            $imageName = time() . '-' . Str::slug($request->title) . '.' . $request->featured_image->extension();
            $request->featured_image->move(public_path('uploads/pages'), $imageName);
            $data['featured_image'] = 'uploads/pages/' . $imageName;
        }

        $page = Page::create($data);
        $this->syncTranslations($request, $page);

        return redirect()->route('pages.index')->with('success', 'Sayfa başarıyla yayınlandı!');
    }

    public function edit(Page $page)
    {
        $locale = request()->query('locale', (string) setting('language_default', 'tr'));
        $translations = $page->translations()->get()->keyBy('locale');
        $editingPage = $page;
        if ($locale !== (string) setting('language_default', 'tr') && isset($translations[$locale])) {
            $editingPage = $page->translationFor($locale);
            $editingPage->{$editingPage->getKeyName()} = $page->getKey();
            $editingPage->featured_image = $page->featured_image;
        }
        return view('backend.pages.edit', ['page' => $editingPage, 'sourcePage' => $page, 'editingLocale' => $locale, 'pageVideos' => $this->pageVideoLibrary(), 'translations' => $translations]);
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content.*.data.slides.*.video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
            'content.*.data.video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
            'content.*.data.columns.*.blocks.*.data.video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
        ]);

        $editingLocale = $request->input('editing_locale', (string) setting('language_default', 'tr'));
        if ($editingLocale !== (string) setting('language_default', 'tr')) {
            $content = $request->input('content', []);
            $content = $this->storePageVideoUploads($request, is_array($content) ? $content : []);
            PageTranslation::updateOrCreate(
                ['page_id' => $page->getKey(), 'locale' => $editingLocale],
                ['title' => trim((string) $request->input('title')), 'slug' => Str::slug($request->input('slug') ?: $request->input('title')), 'content' => $content, 'meta_title' => $request->input('meta_title'), 'meta_description' => $request->input('meta_description')]
            );
            return redirect()->route('pages.edit', ['page' => $page, 'locale' => $editingLocale])->with('success', 'Dil içeriği kaydedildi.');
        }

        $data = $request->except(['_token', '_method', 'featured_image', 'editing_locale']);
        $content = $request->input('content', []);
        $data['content'] = $this->storePageVideoUploads($request, is_array($content) ? $content : []);
        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);

        if ($request->hasFile('featured_image')) {
            // Eski görseli sil
            if ($page->featured_image && File::exists(public_path($page->featured_image))) {
                File::delete(public_path($page->featured_image));
            }
            $imageName = time() . '-' . Str::slug($request->title) . '.' . $request->featured_image->extension();
            $request->featured_image->move(public_path('uploads/pages'), $imageName);
            $data['featured_image'] = 'uploads/pages/' . $imageName;
        }

        $page->update($data);
        $this->syncTranslations($request, $page);

        return redirect()->route('pages.index')->with('success', 'Sayfa başarıyla güncellendi!');
    }


    /**
     * Store uploaded local video files from video blocks, nested column blocks,
     * and MetaSlider slides, then persist only their public paths in page JSON.
     */
    private function storePageVideoUploads(Request $request, array $content): array
    {
        $uploadedFiles = $request->file('content', []);
        $directory = 'uploads/pages/videos';

        foreach ($content as $blockKey => &$block) {
            if (!is_array($block) || !is_array($block['data'] ?? null)) {
                continue;
            }
            $blockData =& $block['data'];

            if (($block['type'] ?? null) === 'video') {
                $file = data_get($uploadedFiles, $blockKey . '.data.video_file');
                $storedPath = $this->storeUploadedPageVideo($file, $directory);
                if ($storedPath !== null) $blockData['url'] = $storedPath;
                unset($blockData['video_file']);
            }

            if (($block['type'] ?? null) === 'slider' && is_array($blockData['slides'] ?? null)) {
                foreach ($blockData['slides'] as $slideKey => &$slide) {
                    if (!is_array($slide)) continue;
                    if (($slide['type'] ?? null) === 'local_video') {
                        $file = data_get($uploadedFiles, $blockKey . '.data.slides.' . $slideKey . '.video_file');
                        $storedPath = $this->storeUploadedPageVideo($file, $directory);
                        if ($storedPath !== null) $slide['source'] = $storedPath;
                    }
                    unset($slide['video_file']);
                }
                unset($slide);
            }

            if (is_array($blockData['columns'] ?? null)) {
                foreach ($blockData['columns'] as $columnKey => &$column) {
                    if (!is_array($column) || !is_array($column['blocks'] ?? null)) continue;
                    foreach ($column['blocks'] as $nestedKey => &$nested) {
                        if (!is_array($nested) || !is_array($nested['data'] ?? null)) continue;
                        $nestedData =& $nested['data'];
                        if (($nested['type'] ?? null) === 'video') {
                            $file = data_get($uploadedFiles, $blockKey . '.data.columns.' . $columnKey . '.blocks.' . $nestedKey . '.data.video_file');
                            $storedPath = $this->storeUploadedPageVideo($file, $directory);
                            if ($storedPath !== null) $nestedData['url'] = $storedPath;
                        }
                        unset($nestedData['video_file']);
                        unset($nestedData);
                    }
                    unset($nested);
                }
                unset($column);
            }
            unset($blockData);
        }
        unset($block);

        return $content;
    }

    private function storeUploadedPageVideo($file, string $directory): ?string
    {
        if (!($file instanceof \Illuminate\Http\UploadedFile) || !$file->isValid()) {
            return null;
        }
        File::ensureDirectoryExists(public_path($directory));
        $extension = match ($file->getMimeType()) {
            'video/webm' => 'webm',
            'video/quicktime' => 'mov',
            default => 'mp4',
        };
        $filename = time() . '-' . Str::random(20) . '.' . $extension;
        $file->move(public_path($directory), $filename);
        return $directory . '/' . $filename;
    }

    private function pageVideoLibrary(): array
    {
        $directory = public_path('uploads/pages/videos');
        if (!File::isDirectory($directory)) return [];

        $files = File::files($directory);
        usort($files, fn($a, $b) => $b->getMTime() <=> $a->getMTime());
        $mimeTypes = ['mp4' => 'video/mp4', 'm4v' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime', 'ogv' => 'video/ogg'];
        $videos = [];
        foreach (array_slice($files, 0, 100) as $file) {
            $extension = strtolower($file->getExtension());
            if (!isset($mimeTypes[$extension])) continue;
            $name = $file->getFilename();
            $videos[] = [
                'name' => $name,
                'mime_type' => $mimeTypes[$extension],
                'full_url' => asset('uploads/pages/videos/' . rawurlencode($name)),
            ];
        }
        return $videos;
    }

    public function destroy(Page $page)
    {
        if ($page->featured_image && File::exists(public_path($page->featured_image))) {
            File::delete(public_path($page->featured_image));
        }
        $page->delete();

        return redirect()->route('pages.index')->with('success', 'Sayfa silindi.');
    }

    public function cloneTranslation(Request $request, Page $page, string $locale)
    {
        abort_unless(array_key_exists($locale, supported_locales()), 404);
        $default = (string) setting('language_default', 'tr');
        abort_if($locale === $default, 422, 'Varsayılan dil kopyalanamaz.');
        PageTranslation::updateOrCreate(
            ['page_id' => $page->getKey(), 'locale' => $locale],
            ['title' => $page->title, 'slug' => Str::slug($page->slug.'-'.$locale), 'content' => $page->content ?? [], 'meta_title' => $page->meta_title, 'meta_description' => $page->meta_description]
        );
        return redirect()->route('pages.edit', ['page' => $page, 'locale' => $locale])->with('success', ucfirst($locale).' sayfası Türkçe içerikten kopyalandı.');
    }

    private function syncTranslations(Request $request, Page $page): void
    {
        foreach ((array) $request->input('translations', []) as $locale => $translation) {
            if (!in_array($locale, active_locales(), true) || $locale === (string) setting('language_default', 'tr') || !is_array($translation)) {
                continue;
            }

            $title = trim((string) ($translation['title'] ?? ''));
            if ($title === '') continue;

            $content = $translation['content'] ?? [];
            if (is_string($translation['content_html'] ?? null) && trim($translation['content_html']) !== '') {
                $content = [[
                    'type' => 'html',
                    'data' => ['html' => $translation['content_html']],
                ]];
            }

            PageTranslation::updateOrCreate(
                ['page_id' => $page->getKey(), 'locale' => $locale],
                [
                    'title' => $title,
                    'slug' => Str::slug($translation['slug'] ?? $title),
                    'content' => is_array($content) ? $content : [],
                    'meta_title' => $translation['meta_title'] ?? null,
                    'meta_description' => $translation['meta_description'] ?? null,
                ]
            );
        }
    }
}
