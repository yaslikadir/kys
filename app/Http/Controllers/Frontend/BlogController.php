<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->with('categories')->orderByDesc('published_at')->orderByDesc('created_at')->paginate(9);
        $categories = PostCategory::whereHas('posts', fn ($query) => $query->published())
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('name')->get();

        return view('frontend.blog.index', compact('posts', 'categories'));
    }

    public function category(PostCategory $category): View
    {
        $posts = $category->posts()->published()->with('categories')
            ->orderByDesc('published_at')->orderByDesc('created_at')->paginate(9)->withQueryString();
        $categories = PostCategory::whereHas('posts', fn ($query) => $query->published())
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('name')->get();

        return view('frontend.blog.category', compact('category', 'posts', 'categories'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && (!$post->published_at || $post->published_at->lte(now())), 404);
        $post->load('categories');
        $categoryIds = $post->categories->modelKeys();
        $relatedPosts = $categoryIds
            ? Post::published()->with('categories')->where('id', '!=', $post->getKey())
                ->whereHas('categories', fn ($query) => $query->whereIn('post_categories.id', $categoryIds))
                ->orderByDesc('published_at')->orderByDesc('created_at')->limit(3)->get()
            : collect();

        return view('frontend.blog.show', compact('post', 'relatedPosts'));
    }
}
