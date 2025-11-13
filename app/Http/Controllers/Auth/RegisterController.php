<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\User;

class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        // Render the registration view.
        return view('auth.register');
    }

    /**
     * Handle a new user registration request.
     *
     * This method:
     * - Validates the registration input data.
     * - Creates a new user with a hashed password.
     * - Logs the user in automatically after registration.
     * - Regenerates the session to prevent fixation attacks.
     * - Redirects the user to the cards page with a success message.
     */
    public function register(Request $request)
    {
        // Validate registration input.
        $request->validate([
            'name' => 'required|string|max:250',
            'username' => 'required|string|max:250|unique:users|regex:/^[a-zA-Z0-9_]+$/',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        // Create the new user with News Hive structure
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'active',
            'is_google_auth' => false,
            'reputation' => 50, // Default reputation
            'created_at' => now(),
        ]);

        // Attempt login for the newly registered user.
        // Can use either email or username for login
        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        // Update last_login timestamp
        Auth::user()->update(['last_login' => now()]);

        // Regenerate session for security (protection against session fixation).
        $request->session()->regenerate();

        // Redirect to cards page with a success message.
        return redirect()->route('cards.index')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
