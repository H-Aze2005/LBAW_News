<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Image;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\RecentItemsService;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function show($id, RecentItemsService $recentItemsService)
    {

        // Get recent items if viewing own profile
        $recentArticles = [];
        $recentProfiles = [];

        if (auth()->check()) {
            $recentArticles = $recentItemsService->getRecentArticles(auth()->id());
            $recentProfiles = $recentItemsService->getRecentProfiles(auth()->id());
        }

        $user = User::with([
            'articles' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
            'followedTags'
        ])->findOrFail($id);

        $drafts = $user->articles->where('status', 'draft');
        $published = $user->articles->where('status', 'published');


        $isFollowing = auth()->check() 
            ? auth()->user()->isFollowing($user)
            : false;

        // Track profile view for logged-in users
        if (auth()->check()) {
            $recentItemsService->addRecentProfile(auth()->id(), $user->id);
        }

        return view('pages.users.show', compact(
            'user', 
            'isFollowing',
            'recentArticles',
            'recentProfiles'
        ));    
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('update-profile', $user);
        
        return view('pages.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'name' => 'required|string|max:250',
            'username' => [
                'required',
                'string',
                'max:250',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:250',
                Rule::unique('users', 'email')->ignore($user->id),
            ],


            'bio' => 'nullable|string',
            'location' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'profile_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'username.regex' => 'Username can only contain letters, numbers, and underscores.',
            'username.unique' => 'This username is already taken.',
            'email.unique' => 'This email is already taken.',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = $file->hashName();
            
            // Store old image ID to delete later
            $oldImageId = $user->profile_image_id;
            
            // Store new image
            $file->storeAs('profile', $fileName, 'NewsHive');
            
            // Create image record
            $image = Image::create([
                'file_path' => 'profile/' . $fileName,
                'uploader_id' => Auth::id(),
                'alt_text' => $validated['name'] . ' profile image'
            ]);
            
            $validated['profile_image_id'] = $image->id;

            // Update user first to remove the foreign key reference
            $user->update(['profile_image_id' => $image->id]);
            
            // Now delete old profile image if exists
            if ($oldImageId && $oldImageId != 1) { // Don't delete default image (id=1)
                $oldImage = Image::find($oldImageId);
                if ($oldImage) {
                    Storage::disk('NewsHive')->delete('profile/' . basename($oldImage->file_path));
                    $oldImage->delete();
                }
            }
        }

        // Handle profile banner upload
        if ($request->hasFile('profile_banner')) {
            $file = $request->file('profile_banner');
            $fileName = $file->hashName();
            
            // Store old banner ID to delete later
            $oldBannerId = $user->profile_banner_id;
            
            // Store new banner
            $file->storeAs('profile', $fileName, 'NewsHive');
            
            // Create image record
            $banner = Image::create([
                'file_path' => 'profile/' . $fileName,
                'uploader_id' => Auth::id(),
                'alt_text' => $validated['name'] . ' profile banner'
            ]);
            
            $validated['profile_banner_id'] = $banner->id;
            
            // Update user first to remove the foreign key reference
            $user->update(['profile_banner_id' => $banner->id]);
            
            // Now delete old banner image if exists
            if ($oldBannerId && $oldBannerId != 2) { // Don't delete default banner (id=2)
                $oldBanner = Image::find($oldBannerId);
                if ($oldBanner) {
                    Storage::disk('NewsHive')->delete('profile/' . basename($oldBanner->file_path));
                    $oldBanner->delete();
                }
            }
        }

        // Remove file fields from validated data before update
        unset($validated['profile_image']);
        unset($validated['profile_banner']);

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

    public function checkUsername(Request $request)
    {
        $username = $request->query('username');
        
        if (empty($username) || strlen($username) < 3) {
            return response()->json(['available' => false]);
        }

        // Check if username matches pattern
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            return response()->json(['available' => false]);
        }

        // Check if username exists in database
        $exists = User::where('username', $username)->exists();
        
        return response()->json(['available' => !$exists]);
    }

    public function checkEmail(Request $request)
    {
        $email = $request->query('email');
        
        if (empty($email) || strlen($email) < 5) {
            return response()->json(['available' => false]);
        }

        // Check if email matches pattern
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['available' => false]);
        }

        // Check if email exists in database
        $exists = User::where('email', $email)->exists();
        
        return response()->json(['available' => !$exists]);
    }

    public function favorites($id)
    {
        $user = User::findOrFail($id);
        
        // Check authorization - only the user can view their own favorites
        if (auth()->id() !== $user->id) {
            abort(403, 'Unauthorized');
        }
        
        // Get favorited articles
        $favoritedArticles = Article::whereHas('reactions', function($query) use ($id) {
            $query->where('user_id', $id)
                  ->where('type', 'favorite');
        })
        ->with(['author', 'coverImage', 'tags'])
        ->orderByDesc(function($query) use ($id) {
            return $query->select('created_at')
                ->from('reaction')
                ->whereColumn('reaction.article_id', 'article.id')
                ->where('user_id', $id)
                ->where('type', 'favorite')
                ->limit(1);
        })
        ->paginate(15);
        
        // Get favorited comments
        $favoritedComments = Comment::whereHas('reactions', function($query) use ($id) {
            $query->where('user_id', $id)
                  ->where('type', 'favorite');
        })
        ->with(['user', 'article'])
        ->where('status', 'visible')
        ->orderByDesc(function($query) use ($id) {
            return $query->select('created_at')
                ->from('reaction')
                ->whereColumn('reaction.comment_id', 'comment.id')
                ->where('user_id', $id)
                ->where('type', 'favorite')
                ->limit(1);
        })
        ->paginate(15);
        
        return view('pages.users.favorites', compact('user', 'favoritedArticles', 'favoritedComments'));
    }

    public function sendPasswordReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'No account found with this email address.'
        ]);

        $user = User::where('email', $request->email)->first();

        // Generate random temporary password
        $temporaryPassword = Str::random(12);

        // Update user password
        $user->password = Hash::make($temporaryPassword);
        $user->save();

        // Send email with temporary password
        try {
            Mail::to($user->email)->send(new PasswordResetMail($user, $temporaryPassword));

            return redirect()->back()->with('success', 'A temporary password has been sent to your email address.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to send email. Please try again later.');
        }
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ], [
            'new_password.confirmed' => 'The new password confirmation does not match.',
            'new_password.min' => 'The new password must be at least 6 characters.',
        ]);

        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.'
            ], 422);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully!'
        ]);
    }
    
}
