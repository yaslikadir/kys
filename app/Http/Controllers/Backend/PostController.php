<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::with('categories')->orderByDesc('published_at')->orderByDesc('created_at');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%'.$search.'%')
                    ->orWhere('excerpt', 'like', '%'.$search.'%');
            });
        }
        if (in_array($request->query('status'), ['draft', 'published'], true)) {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('category_id')) {
            $categoryId = (int) $request->query('category_id');
            $query->whereHas('categories', fn ($builder) => $builder->whereKey($categoryId));
        }

        $posts = $query->paginate(20)->withQueryString();
        $categories = PostCategory::orderBy('name')->get();

        return view('backend.posts.index', compact('posts', 'categories'));
    }

    public function create(): View
    {
        return view('backend.posts.create', [
            'post' => new Post(),
            'categories' => PostCategory::orderBy('name')->get(),
            'translations' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $categoryIds = $validated['categories'] ?? [];
        unset($validated['categories'], $validated['featured_image'], $validated['remove_featured_image']);
        $validated['slug'] = $this->uniqueSlug($request->input('slug'), $validated['title']);
        $validated['published_at'] = $this->resolvePublishedAt($validated['status'], $validated['published_at'] ?? null);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $this->storeFeaturedImage($request->file('featured_image'));
        }

        $post = Post::create($validated);
        $post->categories()->sync($categoryIds);
        $this->syncTranslations($request, $post);

        return redirect()->route('posts.edit', $post)->with('success', 'Yazı kaydedildi.');
    }

    public function uploadInlineImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ]);
        $directory = public_path('uploads/posts/content');
        File::ensureDirectoryExists($directory);
        $file = $validated['image'];
        $extension = strtolower($file->extension() ?: 'jpg');
        $filename = now()->format('YmdHis').'-'.Str::random(18).'.'.$extension;
        $file->move($directory, $filename);

        return response()->json(['location' => asset('uploads/posts/content/'.$filename)]);
    }

    public function edit(Post $post): View
    {
        $post->load('categories');
        return view('backend.posts.edit', [
            'post' => $post,
            'categories' => PostCategory::orderBy('name')->get(),
            'translations' => $post->translations()->get()->keyBy('locale'),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatedData($request, $post);
        $categoryIds = $validated['categories'] ?? [];
        $removeImage = $request->boolean('remove_featured_image');
        unset($validated['categories'], $validated['featured_image'], $validated['remove_featured_image']);
        $validated['slug'] = $this->uniqueSlug($request->input('slug'), $validated['title'], $post);
        $validated['published_at'] = $this->resolvePublishedAt($validated['status'], $validated['published_at'] ?? null);

        if ($request->hasFile('featured_image')) {
            $this->deleteFeaturedImage($post->featured_image);
            $validated['featured_image'] = $this->storeFeaturedImage($request->file('featured_image'));
        } elseif ($removeImage) {
            $this->deleteFeaturedImage($post->featured_image);
            $validated['featured_image'] = null;
        }

        $post->update($validated);
        $post->categories()->sync($categoryIds);
        $this->syncTranslations($request, $post);

        return redirect()->route('posts.edit', $post)->with('success', 'Yazı güncellendi.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteFeaturedImage($post->featured_image);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Yazı silindi.');
    }

    private function validatedData(Request $request, ?Post $post = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:190'],
            'excerpt' => ['nullable', 'string', 'max:3000'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'remove_featured_image' => ['nullable', 'boolean'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:post_categories,id'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ]);
    }

    private function uniqueSlug(?string $requested, string $title, ?Post $ignore = null): string
    {
        $base = Str::slug($requested ?: $title);
        if ($base === '') $base = 'yazi';
        $candidate = $base;
        $suffix = 2;

        while (Post::where('slug', $candidate)->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->getKey()))->exists()) {
            $candidate = $base.'-'.$suffix++;
        }
        return $candidate;
    }

    private function resolvePublishedAt(string $status, mixed $value): mixed
    {
        if ($status !== 'published') return $value;
        return $value ?: now();
    }

    private function storeFeaturedImage(\Illuminate\Http\UploadedFile $file): string
    {
        $directory = public_path('uploads/posts');
        File::ensureDirectoryExists($directory);
        $extension = strtolower($file->extension() ?: 'jpg');
        $filename = now()->format('YmdHis').'-'.Str::random(16).'.'.$extension;
        $file->move($directory, $filename);
        return 'uploads/posts/'.$filename;
    }

    private function deleteFeaturedImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'uploads/posts/')) return;
        $fullPath = public_path($path);
        if (File::exists($fullPath)) File::delete($fullPath);
    }

    private function syncTranslations(Request $request, Post $post): void
    {
        foreach ((array) $request->input('translations', []) as $locale => $translation) {
            if (!in_array($locale, active_locales(), true) || $locale === (string) setting('language_default', 'tr') || !is_array($translation)) {
                continue;
            }

            $title = trim((string) ($translation['title'] ?? ''));
            if ($title === '') continue;

            PostTranslation::updateOrCreate(
                ['post_id' => $post->getKey(), 'locale' => $locale],
                [
                    'title' => $title,
                    'slug' => $this->uniqueTranslationSlug($translation['slug'] ?? null, $title, $locale, $post),
                    'excerpt' => $translation['excerpt'] ?? null,
                    'content' => $translation['content'] ?? null,
                    'meta_title' => $translation['meta_title'] ?? null,
                    'meta_description' => $translation['meta_description'] ?? null,
                ]
            );
        }
    }

    private function uniqueTranslationSlug(?string $requested, string $title, string $locale, Post $post): string
    {
        $base = Str::slug($requested ?: $title) ?: 'yazi';
        $candidate = $base;
        $suffix = 2;
        while (PostTranslation::where('locale', $locale)->where('slug', $candidate)
            ->where('post_id', '!=', $post->getKey())->exists()) {
            $candidate = $base.'-'.$suffix++;
        }
        return $candidate;
    }
}
