<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->string('category')->toString();
        $tagSlug = $request->string('tag')->toString();
        $keyword = trim($request->string('q')->toString());

        $articles = Article::published()
            ->withTranslationsForLocale()
            ->with([
                'category' => fn ($q) => $q->withTranslationsForLocale(),
                'tags' => fn ($q) => $q->withTranslationsForLocale(),
            ])
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($cat) => $cat->where('slug', $categorySlug)))
            ->when($tagSlug !== '', fn ($q) => $q->whereHas('tags', fn ($tag) => $tag->where('slug', $tagSlug)))
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $q->where(function ($inner) use ($keyword): void {
                    $inner->where('title', 'like', "%{$keyword}%")
                        ->orWhere('excerpt', 'like', "%{$keyword}%")
                        ->orWhere('content', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('featured')
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()->withTranslationsForLocale()->orderBy('sort_order')->orderBy('name')->get();
        $tags = Tag::query()->withTranslationsForLocale()->orderBy('name')->get();

        return view('public.articles.index', compact(
            'articles',
            'categories',
            'tags',
            'categorySlug',
            'tagSlug',
            'keyword',
        ));
    }

    public function show(string $slug): View
    {
        $article = Article::published()
            ->withTranslationsForLocale()
            ->where('slug', $slug)
            ->with([
                'category' => fn ($q) => $q->withTranslationsForLocale(),
                'tags' => fn ($q) => $q->withTranslationsForLocale(),
                'profile' => fn ($q) => $q->withTranslationsForLocale(),
            ])
            ->firstOrFail();

        return view('public.articles.show', compact('article'));
    }
}
