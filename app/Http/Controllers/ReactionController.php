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

        // Check if user already reacted to this article
        $existingReaction = Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->first();

        if ($existingReaction) {
            if ($existingReaction->type === $validated['type']) {
                // Remove reaction if clicking the same type again
                $existingReaction->delete();
                return response()->json(['success' => true, 'action' => 'removed']);
            } else {
                // Update reaction type
                $existingReaction->update(['type' => $validated['type']]);
                return response()->json(['success' => true, 'action' => 'updated']);
            }
        }

        // Create new reaction
        Reaction::create([
            'user_id' => Auth::id(),
            'article_id' => $articleId,
            'type' => $validated['type'],
        ]);

        return response()->json(['success' => true, 'action' => 'created']);
    }

    public function destroy($articleId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->delete();
        
        return response()->json(['success' => true]);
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
