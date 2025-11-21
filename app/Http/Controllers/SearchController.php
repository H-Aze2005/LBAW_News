<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        // Base query for articles
        $articles = Article::query()
            ->with(['author', 'tags'])
            ->where('status', 'published');

        // Search across multiple attributes: title, summary, content, authors, and tags
        if ($query) {
            $articles->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                ->orWhere('summary', 'LIKE', "%{$query}%")
                ->orWhere('content', 'LIKE', "%{$query}%")
                ->orWhereHas('author', function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%");
                })
                ->orWhereHas('tags', function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%");
                });
            });
        }

        // Full-text search for better ranking
        if ($query) {
            $articles->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query]);
        }

        $results = $articles->paginate(10);

        return view('pages.search', compact('results', 'query'));
    }
}