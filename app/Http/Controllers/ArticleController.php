<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function home()
    {
        $latestArticles = Article::where('status', 'published')
            ->with('author', 'coverImage')
            ->orderBy('publish_date', 'desc')
            ->limit(6)
            ->get();
        
        return view('pages.home', compact('latestArticles'));
    }

    public function index()
    {
        $articles = Article::where('status', 'published')
            ->with('author', 'tags', 'coverImage')
            ->orderBy('publish_date', 'desc')
            ->paginate(15);
        
        return view('pages.articles.index', compact('articles'));
    }

    public function show($id)
    {
        $article = Article::with(['author', 'tags', 'comments', 'reactions'])->findOrFail($id);
        
        // Increment view count
        $article->increment('view_count');
        
        return view('pages.articles.show', compact('article'));
    }

    public function create()
    {
        $this->authorize('create', Article::class);
        return view('pages.articles.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'cover_img_id' => 'nullable|exists:image,id',
            'status' => 'required|in:draft,published',
        ]);

        $article = Article::create([
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'summary' => $validated['summary'],
            'content' => $validated['content'],
            'cover_img_id' => $validated['cover_img_id'],
            'status' => $validated['status'],
            'publish_date' => $validated['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article created successfully!');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        $this->authorize('update', $article);
        
        return view('pages.articles.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $this->authorize('update', $article);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'cover_img_id' => 'nullable|exists:image,id',
            'status' => 'required|in:draft,published,archived',
        ]);

        $article->update(array_merge($validated, [
            'last_update' => now(),
        ]));

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article updated successfully!');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $this->authorize('delete', $article);
        
        $article->delete();
        
        return redirect()->route('articles.index')
            ->with('success', 'Article deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $articles = Article::whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$query])
            ->where('status', 'published')
            ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query])
            ->paginate(10);
        
        return view('pages.articles.search', compact('articles', 'query'));
    }
}
