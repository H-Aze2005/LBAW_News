<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\TopicProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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
        Gate::authorize('propose-topic');

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:topic_proposal,title',
            'description' => 'nullable|string',
            'requires_trust_score' => 'sometimes|boolean',
        ], [
            'title.unique' => 'A topic with this title has already been proposed.',
        ]);

        $proposal = TopicProposal::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'pending',
            'requires_trust_score' => $validated['requires_trust_score'] ?? false,
        ]);

        return response()->json([
            'success' => true,
            'proposal' => $proposal,
        ]);
    }

    public function follow($tagId)
    {
        $tag = Tag::findOrFail($tagId);

        Gate::authorize('follow-tag', $tag);

        Auth::user()
            ->followedTags()
            ->syncWithoutDetaching($tag->id);

        return response()->json(['success' => true]);
    }

    public function unfollow($tagId)
    {
        $tag = Tag::findOrFail($tagId);

        Gate::authorize('unfollow-tag', $tag);

        Auth::user()
            ->followedTags()
            ->detach($tag->id);

        return response()->json(['success' => true]);
    }
}
