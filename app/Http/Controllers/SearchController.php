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
                $q->where('title', 'LIKE', "%{$query}%")
                ->orWhere('summary', 'LIKE', "%{$query}%")
                ->orWhere('content', 'LIKE', "%{$query}%")
                ->orWhereHas('tags', function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%");
                });
            });
        }
        $counts['articles'] = $articlesQuery->count();

        // Search users
        $usersQuery = User::query()->where('status', 'active');
        if ($query) {
            $usersQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                ->orWhere('username', 'LIKE', "%{$query}%")
                ->orWhere('bio', 'LIKE', "%{$query}%");
            });
        }
        $counts['users'] = $usersQuery->count();

        // Search comments
        $commentsQuery = Comment::query()
            ->with(['user', 'article'])
            ->where('status', 'visible');
        
        if ($query) {
            $commentsQuery->where('content', 'LIKE', "%{$query}%");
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
}