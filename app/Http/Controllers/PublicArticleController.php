<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PublicArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['category', 'author.profile', 'tags'])
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        return view('articles.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::with(['category', 'author.profile', 'tags'])
            ->where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();

        $relatedArticles = Article::with('category')
            ->where('category_id', $article->category_id)
            ->whereNotNull('published_at')
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
