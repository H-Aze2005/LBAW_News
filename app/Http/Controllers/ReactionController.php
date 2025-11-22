<?php

namespace App\Http\Controllers;

use App\Models\Reaction;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReactionController extends Controller
{
    public function store(Request $request, $articleId)
    {
        $article = Article::findOrFail($articleId);

        $validated = $request->validate([
            'type' => 'required|in:favorite,upvote,downvote',
        ]);

        $type = $validated['type'];

        $existingReaction = Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->where('type', $type)
            ->first();

        if ($existingReaction) {
            $existingReaction->delete();
            $action = 'removed';
        } else {
            if ($type === 'upvote') {
                Reaction::where('user_id', Auth::id())
                    ->where('article_id', $articleId)
                    ->where('type', 'downvote')
                    ->delete();
            } elseif ($type === 'downvote') {
                Reaction::where('user_id', Auth::id())
                    ->where('article_id', $articleId)
                    ->where('type', 'upvote')
                    ->delete();
            }

            Reaction::create([
                'user_id' => Auth::id(),
                'article_id' => $articleId,
                'type' => $type,
            ]);
            $action = 'added';
        }

        $upvotes = Reaction::where('article_id', $articleId)->where('type', 'upvote')->count();
        $downvotes = Reaction::where('article_id', $articleId)->where('type', 'downvote')->count();

        return response()->json([
            'success' => true,
            'action' => $action,
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
            'score' => $upvotes - $downvotes,
        ]);
    }




    public function destroy($articleId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->delete();
    
        $upvotes = Reaction::where('article_id', $articleId)->where('type', 'upvote')->count();
        $downvotes = Reaction::where('article_id', $articleId)->where('type', 'downvote')->count();
    
        return response()->json([
            'success' => true,
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
            'score' => $upvotes - $downvotes,
        ]);
    }

    public function favorite($articleId)
    {
        $article = Article::findOrFail($articleId);

        // Check if the user already favorited the article
        $existingReaction = Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->where('type', 'favorite')
            ->first();

        if (!$existingReaction) {
            Reaction::create([
                'user_id' => Auth::id(),
                'article_id' => $articleId,
                'type' => 'favorite',
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function unfavorite($articleId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->where('type', 'favorite')
            ->delete();

        return response()->json(['success' => true]);
    }
}
