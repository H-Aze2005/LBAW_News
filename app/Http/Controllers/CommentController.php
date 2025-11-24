<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $articleId)
    {
        $article = Article::findOrFail($articleId);
        
        $validated = $request->validate([
            'content' => 'required|string|min:1',
            'parent_comment_id' => 'nullable|exists:comment,id',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'article_id' => $articleId,
            'parent_comment_id' => $validated['parent_comment_id'] ?? null,
            'content' => $validated['content'],
            'status' => 'visible',
        ]);

        return response()->json([
            'success' => true,
            'comment' => $comment->load('user'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        // Temporário: ignorar autorização
        // $this->authorize('update', $comment);

        $comment->content = $request->input('content');
        $comment->last_update = now();
        $comment->save();

        return response()->json(['success' => true, 'comment' => $comment]);
    }



    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
    
        // Marcar somente este comentário como deletado
        $comment->update(['status' => 'deleted']);
    
        return response()->json(['success' => true]);
    }

}
