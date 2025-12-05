<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Services\TrustScoreService;

class ArticleController extends Controller
{
    public function create()
    {
        Gate::authorize('create-article', Auth::user()->id);

        return view('pages.article.create');
    }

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
        
        return view('pages.article.show', compact('articles'));
    }

    public function show($id)
    {
        $article = Article::with(['author', 'tags', 'comments', 'reactions'])->findOrFail($id);
        
        // Increment view count
        $article->increment('view_count');
        
        return view('pages.article.show', compact('article'));
    }


    public function store(Request $request)
    {
        Gate::authorize('create-article', Auth::user()->id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'cover_img_id' => 'nullable|exists:image,id',
            'status' => 'required|in:draft,published',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tag,id',
        ]);

        $article = Article::create([
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'summary' => $validated['summary'] ?? null,
            'content' => $validated['content'],
            'cover_img_id' => $validated['cover_img_id'] ?? null,
            'status' => $validated['status'],
            'created_at' => now(),
            'publish_date' => $validated['status'] === 'published' ? now() : null,
        ]);


        // Attach tags if provided
        if (!empty($validated['tags'])) {
            $article->tags()->attach($validated['tags']);
        }

        // Generate trust score if needed (for published articles)
        if ($validated['status'] === 'published') {
            $trustScoreService = app(TrustScoreService::class);
            $trustScoreService->generateTrustScoreIfNeeded($article);
        }

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article created successfully!');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        Gate::authorize('update-article', $article);
        
        return view('pages.article.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        Gate::authorize('update-article', $article);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'cover_img_id' => 'nullable|exists:image,id',
            'status' => 'required|in:draft,published,archived',
            'read_time' => 'nullable|integer|min:1',
        ]);

        if ($validated['status'] === 'published' && $article->status !== 'published') {
            $validated['publish_date'] = now();
        }

        $article->update(array_merge($validated, [
            'last_update' => now(),
        ]));

        if ($article->status !== $validated['status'] && $validated['status'] === 'published') {
            $trustScoreService = app(TrustScoreService::class);
            $trustScoreService->generateTrustScoreIfNeeded($article);
        }

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article updated successfully!');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        
        Gate::authorize('delete-article', $article);
        
        $article->delete();
        
        return redirect()->route('users.show', Auth::id())
            ->with('success', 'Article deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $articles = Article::query()
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$query])
                  ->orWhere('title', 'ILIKE', "%{$query}%")
                  ->orWhere('summary', 'ILIKE', "%{$query}%")
                  ->orWhere('content', 'ILIKE', "%{$query}%");
            })
            ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query])
            ->paginate(10);
        
        return view('pages.articles.search', compact('articles', 'query'));
    }
    public function addTag(Request $request, $articleId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $article = Article::findOrFail($articleId);
        $user = Auth::user();


        $tag = Tag::firstOrCreate(
            ['name' => $request->name],
            [
                'description' => $request->description ?? '',
                'created_by' => $user->id,
                'requires_trust_score' => false,
                'created_at' => now(),
            ]
        );

        $article->tags()->syncWithoutDetaching([$tag->id]);

        return response()->json([
            'success' => true,
            'tag' => $tag,
        ]);
    }
}
