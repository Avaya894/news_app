<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \Illuminate\Support\Facades\Auth;
class LogoutController extends Controller
{
    // Logout() -> Log out user and invalidate the session
    public function logout(Request $request)
    {
        // Logout User
        Auth::logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Regenerate the CSRF token
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
