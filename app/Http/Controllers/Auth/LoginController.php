<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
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
    public function store(LoginRequest $request)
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

            // dd(
            //     Auth::check(),  // true/false
            //     Auth::id(),     // should show UUID
            //     Auth::user()    // should dump user model
            // );

            return redirect()->route('news.index')->with('success', 'Successfully logged in!');
        } else {
            return back()
                ->withErrors([
                    'username' => 'The provided credentials do not match our records.',
                ]);

            // return redirect()->route('login')->with('failed', 'Failed to log in!');
        }
    }
}
