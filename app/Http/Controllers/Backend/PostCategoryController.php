<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = PostCategory::withCount('posts')->orderBy('name');
        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($builder) => $builder->where('name', 'like', '%'.$search.'%')->orWhere('description', 'like', '%'.$search.'%'));
        }
        return view('backend.post-categories.index', ['categories' => $query->paginate(20)->withQueryString()]);
    }

    public function create(): View
    {
        return view('backend.post-categories.create', ['category' => new PostCategory()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($request->input('slug'), $data['name']);
        PostCategory::create($data);
        return redirect()->route('post-categories.index')->with('success', 'Kategori oluşturuldu.');
    }

    public function edit(PostCategory $post_category): View
    {
        return view('backend.post-categories.edit', ['category' => $post_category]);
    }

    public function update(Request $request, PostCategory $post_category): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($request->input('slug'), $data['name'], $post_category);
        $post_category->update($data);
        return redirect()->route('post-categories.index')->with('success', 'Kategori güncellendi.');
    }

    public function destroy(PostCategory $post_category): RedirectResponse
    {
        $post_category->posts()->detach();
        $post_category->delete();
        return redirect()->route('post-categories.index')->with('success', 'Kategori silindi. Yazılar korunmuştur.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:5000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ]);
    }

    private function uniqueSlug(?string $requested, string $name, ?PostCategory $ignore = null): string
    {
        $base = Str::slug($requested ?: $name);
        if ($base === '') $base = 'kategori';
        $candidate = $base;
        $suffix = 2;
        while (PostCategory::where('slug', $candidate)->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->getKey()))->exists()) {
            $candidate = $base.'-'.$suffix++;
        }
        return $candidate;
    }
}
