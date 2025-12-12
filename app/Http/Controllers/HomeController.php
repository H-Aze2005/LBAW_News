<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Tag;
use App\Services\RecentTagsService;

class HomeController extends Controller
{
    public function index(Request $request, RecentTagsService $recentTagsService)
    {
        $type = $request->get('type', 'trending');
        $selectedTag = $request->get('tag'); // Get the selected tag from the request
        $tagLimit = 10;

        try {
            // Get all tag names from the database
            $allTags = Tag::withSum('articles as total_views', 'view_count')
                ->orderByDesc('total_views')
                ->limit($tagLimit)
                ->pluck('name')
                ->toArray();

            // Get recent tags for logged-in user (NEW)
            $recentTags = [];
            if (auth()->check()) {
                $recentTags = $recentTagsService->getRecentTags(auth()->id());
                
                // Track tag click if a tag is selected (NEW)
                if ($selectedTag) {
                    $tag = Tag::where('name', $selectedTag)->first();
                    if ($tag) {
                        $recentTagsService->addRecentTag(auth()->id(), $tag->id);
                    }
                }
            }

            // Get articles (filter by tag if provided)
            $query = Article::with(['author', 'coverImage', 'tags'])
                ->where('status', 'published');

            if ($selectedTag) {
                $query->whereHas('tags', function ($q) use ($selectedTag) {
                    $q->where('name', $selectedTag);
                });
            }

            // Apply sorting
            if ($type === 'top') {
                // Sort by view count (popularity)
                $filteredArticles = $query->orderBy('view_count', 'DESC')->get();
            } elseif ($type === 'recent') {
                // Sort by publish date (most recent first)
                $filteredArticles = $query->orderBy('publish_date', 'DESC')->get();
            } else {
                // Default: Sort by trending (score/time ratio)
                $filteredArticles = $query->withCount([
                    'reactions as upvotes' => function ($q) {
                        $q->where('type', 'upvote');
                    },
                    'reactions as downvotes' => function ($q) {
                        $q->where('type', 'downvote');
                    }
                ])
                ->get()
                ->sortByDesc(function ($article) {
                    $score = $article->upvotes - $article->downvotes;
                    $hoursAgo = max($article->publish_date->diffInHours(now()), 1);
                    return $score / $hoursAgo;
                });
            }

            // Pass recentTags to view (MODIFIED)
            return view('pages.home', compact('type', 'allTags', 'filteredArticles', 'recentTags'));
        } catch (\Exception $e) {
            \Log::error('Error loading home page: ' . $e->getMessage());

            return view('pages.home', [
                'type' => $type,
                'allTags' => [],
                'filteredArticles' => collect(),
                'recentTags' => [], // NEW
                'error' => 'Database connection error. Please try again later.'
            ]);
        }
    }
}