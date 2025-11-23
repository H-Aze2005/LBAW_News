<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $tab = $request->input('tab', 'articles'); // Default to articles tab
        $sort = $request->input('sort', 'relevance');

        // Initialize counts for all tabs
        $counts = [
            'articles' => 0,
            'users' => 0,
            'comments' => 0
        ];

        // Search articles
        $articlesQuery = Article::query()
            ->with(['author', 'tags', 'coverImage', 'reactions', 'comments'])
            ->where('status', 'published');

        if ($query) {
            $articlesQuery->where(function ($q) use ($query) {
                $q->where('title', 'ILIKE', "%{$query}%")
                ->orWhere('summary', 'ILIKE', "%{$query}%")
                ->orWhere('content', 'ILIKE', "%{$query}%")
                ->orWhereHas('tags', function ($q) use ($query) {
                    $q->where('name', 'ILIKE', "%{$query}%");
                });
            });
        }
        $counts['articles'] = $articlesQuery->count();

        // Search users
        $usersQuery = User::query()->where('status', 'active');
        if ($query) {
            $usersQuery->where(function ($q) use ($query) {
                $q->where('name', 'ILIKE', "%{$query}%")
                ->orWhere('username', 'ILIKE', "%{$query}%")
                ->orWhere('bio', 'ILIKE', "%{$query}%");
            });
        }
        $counts['users'] = $usersQuery->count();

        // Search comments
        $commentsQuery = Comment::query()
            ->with(['user', 'article'])
            ->where('status', 'visible');
        
        if ($query) {
            $commentsQuery->where('content', 'ILIKE', "%{$query}%");
        }
        $counts['comments'] = $commentsQuery->count();

        // Paginate results based on selected tab
        $results = null;
        switch ($tab) {
            case 'articles':
                // Apply sorting based on filter
                switch ($sort) {
                    case 'recent':
                        $articlesQuery->orderBy('publish_date', 'DESC');
                        break;
                    case 'popular':
                        $articlesQuery->orderBy('view_count', 'DESC');
                        break;
                    case 'relevance':
                    default:
                        // Sort by score/time ratio (upvotes - downvotes) / time
                        $articlesQuery->orderByRaw('
                            ((SELECT COUNT(*) FROM reaction WHERE article.id = reaction.article_id AND type = \'upvote\') - 
                             (SELECT COUNT(*) FROM reaction WHERE article.id = reaction.article_id AND type = \'downvote\')) 
                            / GREATEST(EXTRACT(EPOCH FROM (NOW() - publish_date)) / 3600, 1) DESC
                        ');
                        
                        // For relevance with search query, also consider text relevance
                        if ($query) {
                            $articlesQuery->orderByRaw('
                                (((SELECT COUNT(*) FROM reaction WHERE article.id = reaction.article_id AND type = \'upvote\') - 
                                  (SELECT COUNT(*) FROM reaction WHERE article.id = reaction.article_id AND type = \'downvote\')) 
                                 / GREATEST(EXTRACT(EPOCH FROM (NOW() - publish_date)) / 3600, 1)) 
                                * (1 + ts_rank(tsvectors, plainto_tsquery(\'english\', ?))) DESC
                            ', [$query]);
                        }
                        break;
                }
                
                $results = $articlesQuery->paginate(15)->appends(['q' => $query, 'tab' => 'articles', 'sort' => $sort]);
                break;
            case 'users':
                $results = $usersQuery->paginate(15)->appends(['q' => $query, 'tab' => 'users']);
                break;
            case 'comments':
                $results = $commentsQuery->paginate(15)->appends(['q' => $query, 'tab' => 'comments']);
                break;
            default: // articles
                $results = $articlesQuery->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query])
                    ->paginate(15)
                    ->appends(['q' => $query, 'tab' => 'articles']);
        }

        return view('pages.search', compact('results', 'query', 'tab', 'counts', 'sort'));
    }

    /**
     * AJAX search endpoint for live search results
     */
    public function ajaxSearch(Request $request)
    {
        $query = $request->input('q');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'articles' => [],
                'users' => [],
            ]);
        }

        // Search articles (limit to 5 for preview)
        $articles = Article::query()
            ->select(['id', 'title', 'summary'])
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'ILIKE', "%{$query}%")
                  ->orWhere('summary', 'ILIKE', "%{$query}%")
                  ->orWhere('content', 'ILIKE', "%{$query}%");
            })
            ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query])
            ->limit(5)
            ->get();

        // Search users (limit to 3 for preview)
        $users = User::query()
            ->select(['id', 'name', 'username', 'profile_image_id'])
            ->with('profileImage:id,file_path')
            ->where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'ILIKE', "%{$query}%")
                  ->orWhere('username', 'ILIKE', "%{$query}%");
            })
            ->limit(3)
            ->get()
            ->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'profile_image' => $user->profileImage 
                        ? asset('storage/' . $user->profileImage->file_path) 
                        : asset('img/default_profile.png')
                ];
            });

        return response()->json([
            'articles' => $articles,
            'users' => $users,
        ]);
    }
}