<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Services\TrustScoreService;
use App\Services\RecentItemsService;

class ArticleController extends Controller
{
    public function create()
    {
        Gate::authorize('create-article');

        $tags = Tag::all();

        return view('pages.article.create', compact('tags'));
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

    public function show($id, RecentItemsService $recentItemsService)
    {
        $article = Article::with([
            'author',
            'tags',
            'reactions',
            'comments.user',
            'comments.reactions',
            'comments.replies.user',
            'comments.replies.reactions',
        ])->findOrFail($id);

        $article->increment('view_count');

        if (auth()->check()) {
            $recentItemsService->addRecentArticle(auth()->id(), $article->id);
        }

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
            'read_time' => 'nullable|integer|min:1',    
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tag,id',
        ]);

        // Handle cover image upload
        $coverImgId = null;
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $fileName = $file->hashName();
            
            // Store new image
            $file->storeAs('post', $fileName, 'NewsHive');
            
            // Create image record
            $image = Image::create([
                'file_path' => 'post/' . $fileName,
                'uploader_id' => Auth::id(),
                'alt_text' => $validated['title'] ?? 'Article cover image'
            ]);
            
            $coverImgId = $image->id;
        }

        $article = Article::create([
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'summary' => $validated['summary'] ?? null,
            'content' => $validated['content'],
            'cover_img_id' => $coverImgId,
            'status' => $validated['status'],
            'read_time' => $validated['read_time'] ?? null,   
            'created_at' => now(),
            'publish_date' => $validated['status'] === 'published' ? now() : null,
        ]);

        if (!empty($validated['tags'])) {
            $article->tags()->attach($validated['tags']);
        }

        if ($validated['status'] === 'published') {
            $trustScoreService = app(TrustScoreService::class);
            if ($trustScoreService->requiresTrustScore($article)) {
                $trustScoreService->generateTrustScore($article);
            }
        }

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article created successfully!');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        Gate::authorize('update-article', $article);

        $tags = Tag::all();
        
        return view('pages.article.edit', compact('article', 'tags'));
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
            'cover_img_id' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,archived',
            'read_time' => 'nullable|integer|min:1',
            'tags' => 'nullable|array', 
            'tags.*' => 'exists:tag,id', 
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $fileName = $file->hashName();
            
            // Store old image ID to delete later
            $oldImageId = $article->cover_img_id;
            
            // Store new image
            $file->storeAs('post', $fileName, 'NewsHive');
            
            // Create image record
            $image = Image::create([
                'file_path' => 'post/' . $fileName,
                'uploader_id' => Auth::id(),
                'alt_text' => $validated['title'] ?? 'Article cover image'
            ]);
            
            $validated['cover_img_id'] = $image->id;
            
            // Update article first to remove the foreign key reference
            $article->update(['cover_img_id' => $image->id]);
            
            // Now delete old cover image if exists
            if ($oldImageId) {
                $oldImage = Image::find($oldImageId);
                if ($oldImage) {
                    Storage::disk('NewsHive')->delete('post/' . basename($oldImage->file_path));
                    $oldImage->delete();
                }
            }
        }

        if ($validated['status'] === 'published' && $article->status !== 'published') {
            $validated['publish_date'] = now();
        }

        $article->update(array_merge($validated, [
            'last_update' => now(),
        ]));

        $article->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article updated successfully!');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        
        Gate::authorize('delete-article', $article);
        
        $article->delete();
        
        return redirect()->back()->with('success', 'Article deleted successfully!');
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
