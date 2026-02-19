<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Bookmark;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index()
    {
        $bookmarks = Bookmark::where('user_id', Auth::id())->with('article')->get();
        return view('bookmarks.index', compact('bookmarks'));
    }

    public function store(Request $request)
    {
        // Allow bookmarking by existing ID OR by providing article data (for API articles)
        $request->validate([
            'article_id' => 'nullable|exists:articles,id',
            'url' => 'required_without:article_id|url',
            'title' => 'required_without:article_id|string',
            'source' => 'nullable|string',
            'image_url' => 'nullable|url',
            'description' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $articleId = $request->article_id;

        // If no ID is provided, it's an API article. Find or Create it.
        if (!$articleId) {
            $article = Article::firstOrCreate(
                ['url' => $request->url],
                [
                    'title' => $request->title,
                    'source' => $request->source,
                    'image_url' => $request->image_url,
                    'description' => $request->description,
                    'published_at' => $request->published_at ? \Carbon\Carbon::parse($request->published_at) : now(),
                    'content' => $request->description, // Fallback for content
                ]
            );
            $articleId = $article->id;
        }

        // Prevent duplicates
        $bookmark = Bookmark::firstOrCreate([
            'user_id' => Auth::id(),
            'article_id' => $articleId
        ]);

        return redirect()->back()->with('success', 'Article bookmarked successfully.');
    }

    public function destroy($id)
    {
        Bookmark::where('user_id', Auth::id())
                ->where('article_id', $id)
                ->delete();

        return redirect()->back()->with('success', 'Bookmark removed.');
    }
}
