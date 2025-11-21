<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $filters = $request->only(['author', 'tags', 'date_range']);

        // Base query for articles
        $articles = Article::query()
            ->with(['author', 'tags'])
            ->where('status', 'published');

        // FR.031: Exact Match Search
        if ($query) {
            $articles->where('title', $query)
                     ->orWhereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$query])
                     ->orWhere('summary', 'LIKE', "%{$query}%")
                     ->orWhere('content', 'LIKE', "%{$query}%");
        }

        // FR.032: Full-text Search
        if ($query) {
            $articles->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query]);
        }

        // FR.033: Search over Multiple Attributes
        if ($query) {
            $articles->where(function ($q) use ($query) {
                $q->orWhere('subtitle', 'LIKE', "%{$query}%")
                  ->orWhereHas('tags', function ($q) use ($query) {
                      $q->where('name', 'LIKE', "%{$query}%");
                  });
            });
        }

        // FR.034: Apply Search Filters
        if (!empty($filters['author'])) {
            $articles->whereHas('author', function ($q) use ($filters) {
                $q->where('name', 'LIKE', "%{$filters['author']}%");
            });
        }

        if (!empty($filters['tags'])) {
            $articles->whereHas('tags', function ($q) use ($filters) {
                $q->whereIn('name', $filters['tags']);
            });
        }

        if (!empty($filters['date_range']) && is_array($filters['date_range']) && count($filters['date_range']) === 2) {
            [$startDate, $endDate] = $filters['date_range'];

            // Ensure both dates are valid before applying the filter
            if ($startDate && $endDate) {
                $articles->whereBetween('publish_date', [$startDate, $endDate]);
            }
        }

        $results = $articles->paginate(10);

        return view('pages.search', compact('results', 'query', 'filters'));
    }
}