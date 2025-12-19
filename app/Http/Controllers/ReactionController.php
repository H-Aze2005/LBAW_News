<?php

namespace App\Http\Controllers;

use App\Models\Reaction;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;
use Illuminate\Support\Facades\Gate;


class ReactionController extends Controller
{

    public function storeArticleReaction(Request $request, Article $article)
    {
        $validated = $request->validate([
            'type' => 'required|in:upvote,downvote'
        ]);

        $this->handleReaction($article->id, 'article_id', $validated['type']);

        $upvotes = Reaction::where('article_id', $article->id)->where('type', 'upvote')->count();
        $downvotes = Reaction::where('article_id', $article->id)->where('type', 'downvote')->count();

        return response()->json([
            'success' => true,
            'score' => $upvotes - $downvotes,
            'upvotes' => $upvotes,
            'downvotes' => $downvotes
        ]);
    }

    public function destroyArticleReaction($articleId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->delete();

        $upvotes = Reaction::where('article_id', $articleId)->where('type', 'upvote')->count();
        $downvotes = Reaction::where('article_id', $articleId)->where('type', 'downvote')->count();

        return response()->json([
            'success' => true,
            'score' => $upvotes - $downvotes,
            'upvotes' => $upvotes,
            'downvotes' => $downvotes
        ]);
    }

    public function favoriteArticle($articleId)
    {
        $existing = Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->where('type', 'favorite')
            ->first();

        if (!$existing) {
            Reaction::create([
                'user_id' => Auth::id(),
                'article_id' => $articleId,
                'type' => 'favorite',
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function unfavoriteArticle($articleId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('article_id', $articleId)
            ->where('type', 'favorite')
            ->delete();

        return response()->json(['success' => true]);
    }


    public function storeCommentReaction(Request $request, $commentId)
    {
        $validated = $request->validate([
            'type' => 'required|in:upvote,downvote'
        ]);
    
        $this->handleReaction($commentId, 'comment_id', $validated['type']);
    
        $upvotes = Reaction::where('comment_id', $commentId)->where('type', 'upvote')->count();
        $downvotes = Reaction::where('comment_id', $commentId)->where('type', 'downvote')->count();
        $comment = Comment::findOrFail($commentId);

        return response()->json([
            'success' => true,
            'score' => $upvotes - $downvotes,
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
            'canDelete' => auth()->check() ? auth()->user()->can('delete', $comment) : false
        ]);
    }
    

    public function destroyCommentReaction($commentId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('comment_id', $commentId)
            ->delete();

        $upvotes = Reaction::where('comment_id', $commentId)->where('type', 'upvote')->count();
        $downvotes = Reaction::where('comment_id', $commentId)->where('type', 'downvote')->count();

        return response()->json([
            'success' => true,
            'score' => $upvotes - $downvotes,
            'upvotes' => $upvotes,
            'downvotes' => $downvotes
        ]);
    }

    public function favoriteComment($commentId)
    {
        $existing = Reaction::where('user_id', Auth::id())
            ->where('comment_id', $commentId)
            ->where('type', 'favorite')
            ->first();

        if (!$existing) {
            Reaction::create([
                'user_id' => Auth::id(),
                'comment_id' => $commentId,
                'type' => 'favorite',
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function unfavoriteComment($commentId)
    {
        Reaction::where('user_id', Auth::id())
            ->where('comment_id', $commentId)
            ->where('type', 'favorite')
            ->delete();

        return response()->json(['success' => true]);
    }


    private function handleReaction($id, $column, $type)
    {
        $existing = Reaction::where('user_id', Auth::id())
            ->where($column, $id)
            ->where('type', $type)
            ->first();

        if ($existing) {
            $existing->delete();
            return;
        }


        if ($type === 'upvote') {
            Reaction::where('user_id', Auth::id())->where($column, $id)->where('type', 'downvote')->delete();
        } elseif ($type === 'downvote') {
            Reaction::where('user_id', Auth::id())->where($column, $id)->where('type', 'upvote')->delete();
        }

        Reaction::create([
            'user_id' => Auth::id(),
            $column => $id,
            'type' => $type,
        ]);
    }
}

