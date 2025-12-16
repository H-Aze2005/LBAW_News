<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Services\RecentItemsService;

class SearchController extends Controller
{
    public function index(Request $request, RecentItemsService $recentItemsService)
    {
        $query = $request->input('q');
        $tab = $request->input('tab', 'articles');
        $sort = $request->input('sort', 'trending');

        // Initialize counts for all tabs
        $counts = [
            'articles' => 0,
            'users' => 0,
            'comments' => 0
        ];

        // Get recent items for logged-in user
        $recentArticles = [];
        $recentProfiles = [];

        if (auth()->check()) {
            $recentArticles = $recentItemsService->getRecentArticles(auth()->id());
            $recentProfiles = $recentItemsService->getRecentProfiles(auth()->id());
        }

        // New filter parameters
        $filters = [
            'tags' => $request->input('tags', []),
            'author' => $request->input('author'),
            'date_range' => $request->input('date_range'), // Add this
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'view_range' => $request->input('view_range'), // Add this
            'min_views' => $request->input('min_views'),
            'has_images' => $request->input('has_images'),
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

        // **APPLY FILTERS BEFORE COUNTING**
        // Tag filter
        if (!empty($filters['tags'])) {
            $articlesQuery->whereHas('tags', function($q) use ($filters) {
                $q->whereIn('tag.id', $filters['tags']);
            });
        }

        // Author filter
        if ($filters['author']) {
            $articlesQuery->where('author_id', $filters['author']);
        }

        // Date range filter (preset ranges)
        if ($filters['date_range']) {
            switch ($filters['date_range']) {
                case 'today':
                    $articlesQuery->whereDate('publish_date', today());
                    break;
                case 'week':
                    $articlesQuery->where('publish_date', '>=', now()->subWeek());
                    break;
                case 'month':
                    $articlesQuery->where('publish_date', '>=', now()->subMonth());
                    break;
                case 'year':
                    $articlesQuery->where('publish_date', '>=', now()->subYear());
                    break;
            }
        }

        // Custom date range filter
        if ($filters['date_from']) {
            $articlesQuery->where('publish_date', '>=', $filters['date_from']);
        }
        if ($filters['date_to']) {
            $articlesQuery->where('publish_date', '<=', $filters['date_to']);
        }

        // View range filter
        if ($filters['view_range']) {
            switch ($filters['view_range']) {
                case '0-100':
                    $articlesQuery->whereBetween('view_count', [0, 100]);
                    break;
                case '100-500':
                    $articlesQuery->whereBetween('view_count', [100, 500]);
                    break;
                case '500-1000':
                    $articlesQuery->whereBetween('view_count', [500, 1000]);
                    break;
                case '1000+':
                    $articlesQuery->where('view_count', '>', 1000);
                    break;
            }
        }

        // Has images filter
        if ($filters['has_images']) {
            $articlesQuery->whereNotNull('cover_img_id');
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

        // Apply sorting and paginate results based on selected tab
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
                    case 'trending':
                    default:
                        // Sort by score/time ratio
                        $articlesQuery->orderByRaw('
                            ((SELECT COUNT(*) FROM reaction WHERE article.id = reaction.article_id AND type = \'upvote\') - 
                             (SELECT COUNT(*) FROM reaction WHERE article.id = reaction.article_id AND type = \'downvote\')) 
                            / GREATEST(EXTRACT(EPOCH FROM (NOW() - publish_date)) / 3600, 1) DESC
                        ');
                        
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
                
                $results = $articlesQuery->paginate(15)->appends($request->all());
                break;
            case 'users':
                $results = $usersQuery->paginate(15)->appends($request->all());
                break;
            case 'comments':
                $results = $commentsQuery->paginate(15)->appends($request->all());
                break;
        }

        // Get facet counts for filters (only for articles tab)
        $facets = [];
        if ($tab === 'articles') {
            $facets = $this->getFacetCounts($query, $filters);
        } else {
            // Initialize empty facets for other tabs to prevent errors
            $facets = [
                'tags' => collect([]),
                'authors' => collect([]),
                'date_ranges' => [
                    'today' => 0,
                    'week' => 0,
                    'month' => 0,
                    'year' => 0,
                ],
                'view_ranges' => [
                    '0-100' => 0,
                    '100-500' => 0,
                    '500-1000' => 0,
                    '1000+' => 0,
                ],
            ];
        }

        return view('pages.search', compact('results', 'query', 'tab', 'counts', 'sort', 'filters', 'facets', 'recentArticles', 'recentProfiles'));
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

    /**
     * Calculate facet counts for search refinement
     */
    private function getFacetCounts($query, $currentFilters)
    {
        $baseQuery = Article::query()
            ->where('status', 'published');

        if ($query) {
            $baseQuery->where(function ($q) use ($query) {
                $q->where('title', 'ILIKE', "%{$query}%")
                  ->orWhere('summary', 'ILIKE', "%{$query}%")
                  ->orWhere('content', 'ILIKE', "%{$query}%");
            });
        }

        $articleIds = $baseQuery->pluck('id')->toArray();

        return [
            'tags' => \App\Models\Tag::select('tag.*')
                ->selectRaw('COUNT(article_tag.article_id) as articles_count')
                ->join('article_tag', 'tag.id', '=', 'article_tag.tag_id')
                ->whereIn('article_tag.article_id', $articleIds)
                ->groupBy('tag.id')
                ->havingRaw('COUNT(article_tag.article_id) > 0')
                ->orderByRaw('COUNT(article_tag.article_id) DESC')
                ->limit(20)
                ->get(),

            'authors' => User::select('users.*')
                ->selectRaw('COUNT(article.id) as articles_count')
                ->join('article', 'users.id', '=', 'article.author_id')
                ->whereIn('article.id', $articleIds)
                ->groupBy('users.id')
                ->havingRaw('COUNT(article.id) > 0')
                ->orderByRaw('COUNT(article.id) DESC')
                ->limit(10)
                ->get(),

            'date_ranges' => [
                'today' => $baseQuery->clone()->whereDate('publish_date', today())->count(),
                'week' => $baseQuery->clone()->where('publish_date', '>=', now()->subWeek())->count(),
                'month' => $baseQuery->clone()->where('publish_date', '>=', now()->subMonth())->count(),
                'year' => $baseQuery->clone()->where('publish_date', '>=', now()->subYear())->count(),
            ],

            'view_ranges' => [
                '0-100' => $baseQuery->clone()->whereBetween('view_count', [0, 100])->count(),
                '100-500' => $baseQuery->clone()->whereBetween('view_count', [100, 500])->count(),
                '500-1000' => $baseQuery->clone()->whereBetween('view_count', [500, 1000])->count(),
                '1000+' => $baseQuery->clone()->where('view_count', '>', 1000)->count(),
            ],
        ];
    }

}