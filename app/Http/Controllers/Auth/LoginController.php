<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Create() -> Shows the User Login form
    public function create()
    {
        return view('auth.login');
    }

    // Store() -> Authenticates the user
    public function store(StoreLoginRequest $request)
    {
        // Validates the request data (UserName, Password)
        $credentials = $request->validated();

        // Attempt to log the user in via Auth facade
        if (
            Auth::attempt([
                'UserName' => $credentials['UserName'],
                'password' => $credentials['Password']
            ])
        ) {
            $request->session()->regenerate();

            // Debug 
            /*
            dd(
                Auth::check(),  // true/false
                Auth::id(),     // should show UUID
                Auth::user()    // should dump user model
            );
            */

            return redirect()->intended(route('news.index'))->with('success', 'Successfully logged in!');
        } else {
            // Redirect back to login page + Error
            return back()
                ->withErrors([
                    'username' => 'The provided credentials do not match our records.',
                ]);
        }
    }
}
