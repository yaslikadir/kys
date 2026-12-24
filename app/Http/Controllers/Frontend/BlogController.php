<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTranslation;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->with(['categories', 'translations'])->orderByDesc('published_at')->orderByDesc('created_at')->paginate(9);
        $posts->setCollection($posts->getCollection()->map(fn (Post $post) => $post->translationFor()));
        $categories = PostCategory::whereHas('posts', fn ($query) => $query->published())
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('name')->get();

        return view('frontend.blog.index', compact('posts', 'categories'));
    }

    public function category(PostCategory $category): View
    {
        $posts = $category->posts()->published()->with(['categories', 'translations'])
            ->orderByDesc('published_at')->orderByDesc('created_at')->paginate(9)->withQueryString();
        $posts->setCollection($posts->getCollection()->map(fn (Post $post) => $post->translationFor()));
        $categories = PostCategory::whereHas('posts', fn ($query) => $query->published())
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('name')->get();

        return view('frontend.blog.category', compact('category', 'posts', 'categories'));
    }

    public function show(string $slug): View
    {
        $post = Post::with(['categories', 'translations'])->where('slug', $slug)->first();
        if (!$post && current_locale() !== (string) setting('language_default', 'tr')) {
            $translation = PostTranslation::where('locale', current_locale())->where('slug', $slug)->first();
            $post = $translation?->post()->with(['categories', 'translations'])->first();
        }
        abort_unless($post, 404);
        $post = $post->translationFor();
        abort_unless($post->status === 'published' && (!$post->published_at || $post->published_at->lte(now())), 404);
        $categoryIds = $post->categories->modelKeys();
        $relatedPosts = $categoryIds
            ? Post::published()->with(['categories', 'translations'])->where('id', '!=', $post->getKey())
                ->whereHas('categories', fn ($query) => $query->whereIn('post_categories.id', $categoryIds))
                ->orderByDesc('published_at')->orderByDesc('created_at')->limit(3)->get()
            : collect();
        $relatedPosts = $relatedPosts->map(fn (Post $item) => $item->translationFor());

        return view('frontend.blog.show', compact('post', 'relatedPosts'));
    }
}
