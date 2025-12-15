<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\TopicProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('articles')->get();
        return view('pages.tags.index', compact('tags'));
    }
    
    public function create()
    {
    return view('pages.tags.propose');
    }

    public function show($id)
    {
        $tag = Tag::with(['articles' => function($query) {
            $query->where('status', 'published')->orderBy('publish_date', 'desc');
        }])->findOrFail($id);
        
        return view('pages.tags.show', compact('tag'));
    }

    public function propose(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:topic_proposal,title',
            'description' => 'nullable|string',
            'requires_trust_score' => 'required|boolean',
        ]);

        $proposal = TopicProposal::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'pending',
            'requires_trust_score' => $validated['requires_trust_score'],
        ]);

        return response()->json([
            'success' => true,
            'proposal' => $proposal,
        ]);
    }

    public function follow($tagId)
    {
        $user = Auth::user();
        $user->followedTags()->attach($tagId);
        
        return response()->json(['success' => true]);
    }

    public function unfollow($tagId)
    {
        $user = Auth::user();
        $user->followedTags()->detach($tagId);
        
        return response()->json(['success' => true]);
    }
}
