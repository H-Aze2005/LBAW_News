<?php
 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Show the login form.
     *
     * If the user is already authenticated, redirect them
     * to the home page instead of showing the form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        } else {
            return view('auth.login');
        }
    }

    /**
     * Process an authentication attempt.
     *
     * Validates the incoming request, checks the provided
     * credentials, and logs the user in if successful.
     * The session is regenerated to protect against session fixation.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validate the request data.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        
        // Check if remember me checkbox is checked
        $remember = $request->has('remember') && $request->input('remember') == '1';
 
        // Attempt to authenticate and log in the user.
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Check if user is blocked or deleted
            if ($user->status === 'blocked') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been blocked. Please contact support.',
                ])->onlyInput('email');
            }
            
            if ($user->status === 'deleted') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'This account no longer exists.',
                ])->onlyInput('email');
            }
            
            // Update last login timestamp
            $user->last_login = now();
            $user->save();
            
            // Regenerate the session ID to prevent session fixation attacks.
            $request->session()->regenerate();
 
            // Redirect the user to their intended destination (default: home).
            return redirect()->intended(route('home'));
        }
 
        // Authentication failed: return back with an error message.
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
