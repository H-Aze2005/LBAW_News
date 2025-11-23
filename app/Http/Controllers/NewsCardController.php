<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsCardController extends Controller
{
    /**
     * Get articles formatted for news card display
     * Returns only the essential data needed for cards
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'recent');
        $filterTag = $request->get('tag');
        $search = $request->get('q');

        try {
            $query = Article::query()
                ->select([
                    'article.id',
                    'article.title',
                    'article.summary',
                    'article.content',
                    'article.author_id',
                    'article.cover_img_id',
                    'article.publish_date',
                    'article.view_count'
                ])
                ->with([
                    'author:id,name,username',
                    'coverImage:id,file_path',
                    'tags:tag.id,tag.name'
                ])
                ->where('status', 'published');

            // Apply tag filter
            if ($filterTag) {
                $query->whereHas('tags', function($q) use ($filterTag) {
                    $q->where('name', $filterTag);
                });
            }

            // Apply search filter
            if ($search) {
                $query->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$search])
                    ->orWhere('title', 'ILIKE', "%{$search}%");
            }

            // Apply sorting
            if ($type === 'top') {
                // Join with reactions to calculate net votes
                $query->leftJoin('reaction', 'article.id', '=', 'reaction.article_id')
                    ->selectRaw('
                        SUM(CASE WHEN reaction.type = \'upvote\' THEN 1 ELSE 0 END) as upvotes,
                        SUM(CASE WHEN reaction.type = \'downvote\' THEN 1 ELSE 0 END) as downvotes
                    ')
                    ->groupBy('article.id')
                    ->orderByRaw('(SUM(CASE WHEN reaction.type = \'upvote\' THEN 1 ELSE 0 END) - SUM(CASE WHEN reaction.type = \'downvote\' THEN 1 ELSE 0 END)) DESC');
            } else {
                $query->orderBy('publish_date', 'DESC');
            }

            $articles = $query->paginate(15);

            // Transform articles into news card format
            $newsCards = $articles->map(function($article) {
                return $this->transformToNewsCard($article);
            });

            return response()->json([
                'success' => true,
                'data' => $newsCards,
                'pagination' => [
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                    'per_page' => $articles->perPage(),
                    'total' => $articles->total()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch articles'
            ], 500);
        }
    }

    /**
     * Transform Article model to news card format
     */
    private function transformToNewsCard($article)
    {
        // Calculate net votes
        $upvotes = $article->reactions()->where('type', 'upvote')->count();
        $downvotes = $article->reactions()->where('type', 'downvote')->count();
        $commentsCount = $article->comments()->where('status', 'visible')->count();

        return [
            'id' => $article->id,
            'title' => $article->title,
            'content' => $article->summary ?? Str::limit($article->content, 150),
            'imageUrl' => $article->coverImage ? asset($article->coverImage->file_path) : null,
            'authorId' => $article->author_id,
            'authorName' => $article->author->name,
            'publishedAt' => $article->publish_date,
            'tags' => $article->tags->pluck('name')->toArray(),
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
            'commentsCount' => $commentsCount,
            'viewCount' => $article->view_count
        ];
    }

    /**
     * Get a single article in news card format
     */
    public function show($id)
    {
        try {
            $article = Article::with(['author', 'coverImage', 'tags', 'reactions', 'comments'])
                ->where('status', 'published')
                ->findOrFail($id);

            $newsCard = $this->transformToNewsCard($article);

            return response()->json([
                'success' => true,
                'data' => $newsCard
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }
    }
}