<?php

namespace App\Http\Controllers;

use App\Data\Posts;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $q = trim((string) $request->query('q', ''));
        $featured = Posts::featured();

        $posts = collect(Posts::all())
            ->reject(fn ($p) => ! empty($p['featured']) && ! $category && $q === '')
            ->when($category, fn ($c) => $c->where('category', $category))
            ->when($q !== '', fn ($c) => $c->filter(fn ($p) => str_contains(
                mb_strtolower($p['title'].' '.$p['excerpt']), mb_strtolower($q)
            )))
            ->sortByDesc('date')
            ->values();

        return view('blog.index', [
            'featured' => $featured,
            'posts' => $posts,
            'categories' => Posts::CATEGORIES,
            'activeCategory' => $category,
            'q' => $q,
        ]);
    }

    public function show(string $slug)
    {
        $post = Posts::find($slug);
        abort_unless($post, 404);

        $related = collect(Posts::all())
            ->where('slug', '!=', $slug)
            ->sortByDesc(fn ($p) => ($p['category'] === $post['category'] ? 1 : 0).$p['date'])
            ->take(3)
            ->values();

        return view('blog.show', [
            'post' => $post,
            'related' => $related,
            'categories' => Posts::CATEGORIES,
        ]);
    }
}
