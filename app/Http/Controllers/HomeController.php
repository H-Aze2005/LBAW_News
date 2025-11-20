<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'recent');
        $filterTag = $request->get('tag');

        try {
            $allTags = Tag::pluck('name')->toArray();

            $query = Article::with(['author:id,name,username', 'coverImage:id,file_path', 'tags:tag.id,tag.name'])
                ->where('status', 'published');

            if ($filterTag) {
                $query->whereHas('tags', function($q) use ($filterTag) {
                    $q->where('name', $filterTag);
                });
            }

            if ($type === 'top') {
                // Calculate net votes
                $query->withCount([
                    'reactions as upvotes' => function($q) {
                        $q->where('type', 'upvote');
                    },
                    'reactions as downvotes' => function($q) {
                        $q->where('type', 'downvote');
                    }
                ])
                ->orderByRaw('(SELECT COUNT(*) FROM reaction WHERE article_id = article.id AND type = \'upvote\') - (SELECT COUNT(*) FROM reaction WHERE article_id = article.id AND type = \'downvote\') DESC');
            } else {
                $query->orderBy('publish_date', 'DESC');
            }

            $filteredArticles = $query->get()->map(function($article) {
                // Transform to news card format
                return $this->transformArticleForCard($article);
            });

            return view('pages.home', compact('type', 'allTags', 'filteredArticles'));
        } catch (\Exception $e) {
            return view('pages.home', [
                'type' => $type,
                'allTags' => [],
                'filteredArticles' => collect(),
                'error' => 'Database connection error. Please try again later.'
            ]);
        }
    }

    private function transformArticleForCard($article)
    {
        return (object) [
            'id' => $article->id,
            'title' => $article->title,
            'content' => $article->summary ?? $article->content,
            'imageUrl' => $article->coverImage ? asset($article->coverImage->file_path) : null,
            'authorId' => $article->author_id,
            'authorName' => $article->author->name,
            'publishedAt' => $article->publish_date,
            'tags' => $article->tags->pluck('name')->toArray(),
            'upvotes' => $article->reactions->where('type', 'upvote')->count(),
            'downvotes' => $article->reactions->where('type', 'downvote')->count(),
            'commentsCount' => $article->comments()->where('status', 'visible')->count(),
        ];
    }
}