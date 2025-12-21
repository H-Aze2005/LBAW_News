<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect() {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle() {

        $google_user = Socialite::driver('google')->stateless()->user();
        $user = User::where('google_id', $google_user->getId())->first();
        
        // If the user does not exist, create one
        if (!$user) {

            // Store the provided name, email, and Google ID in the database
            $new_user = User::create([
                'name' => $google_user->getName(),
                'email' => $google_user->getEmail(),
                'google_id' => $google_user->getId(),
                'profile_banner_id'=> 2,
            ]);

            Auth::login($new_user);

            // Redirect to homepage with flag to show username setup modal
            return redirect('/')->with('showUsernameModal', true);

        // Otherwise, simply log in with the existing user
        } else {
            Auth::login($user);
            
            // Check if user still needs to set up username
            if (empty($user->username)) {
                return redirect('/')->with('showUsernameModal', true);
            }
        }

        // After login, redirect to homepage
        return redirect()->intended('/');
    }

    public function setupUsername(Request $request) {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users', 'regex:/^[a-zA-Z0-9_]+$/'],
        ], [
            'username.required' => 'Username is required.',
            'username.unique' => 'This username is already taken.',
            'username.regex' => 'Username can only contain letters, numbers, and underscores.',
        ]);

        $user = Auth::user();
        $user->username = $request->username;
        $user->save();

        return redirect('/')->with('success', 'Username set successfully!');
    }
}
