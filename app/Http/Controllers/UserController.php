<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    public function show($id)
    {
        $user = User::with(['articles' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        $isFollowing = auth()->check() 
        ? auth()->user()->isFollowing($user)
        : false;

        return view('pages.users.show', compact('user', 'isFollowing'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('update', $user);
        
        return view('pages.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('update', $user);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'bio' => 'nullable|string',
            'location' => 'nullable|string',
            'profile_image_id' => 'nullable|exists:image,id',
            'profile_banner_id' => 'nullable|exists:image,id',
        ]);

        $user->update($validated);
        
        return redirect()->route('users.show', $user->id)
            ->with('success', 'Profile updated successfully!');
    }

    public function follow($id)
    {
        $userToFollow = User::findOrFail($id);
        
        if (Auth::id() === $userToFollow->id) {
            return response()->json(['error' => 'Cannot follow yourself'], 400);
        }
        
        Auth::user()->following()->attach($userToFollow->id);
        
        return response()->json(['success' => true]);
    }

    public function unfollow($id)
    {
        Auth::user()->following()->detach($id);
        
        return response()->json(['success' => true]);
    }

    public function followers($id)
    {
        $user = User::findOrFail($id);
        $followers = $user->followers()->paginate(20);
        
        return view('pages.users.followers', compact('user', 'followers'));
    }

    public function following($id)
    {
        $user = User::findOrFail($id);
        $following = $user->following()->paginate(20);
        
        return view('pages.users.following', compact('user', 'following'));
    }

    public function destroy($id)
    {

        $user = User::findOrFail($id);

        Gate::authorize('delete', $user);

        DB::select('SELECT soft_delete_user(?)', [$id]);

        Auth::logout();

        return redirect()->route('home')->with('success', 'Your account has been deleted and you have been logged out.');
    }
    
}
