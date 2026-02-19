<?php

namespace App\Http\Controllers;

use App\Services\NewsService;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    public function index(Request $request)
    {
        $category = $request->get('category');
        $query = $request->get('q');
        
        $articles = $this->newsService->fetchLatestNews($category, $query);
        $categories = $this->newsService->fetchCategories();

        if ($request->wantsJson()) {
            return response()->json([
                'articles' => $articles,
                'categories' => $categories
            ]);
        }

        return view('home', compact('articles', 'categories'));
    }

    public function show($id)
    {
        $article = Article::find($id);
        
        if (!$article) {
            return redirect()->back()->with('error', 'Article not found locally.');
        }

        return view('article-detail', compact('article'));
    }
}
