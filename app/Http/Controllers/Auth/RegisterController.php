<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Create() -> Show the User SignUp form
    public function create()
    {
        return view('auth.register');
    }

    // Store() -> Creates a new user
    public function store(RegisterRequest $request)
    {
        // Validated the Request data (username, password)
        $validated_request = $request->validated();

        // Create the user in the database
        $user = User::create($validated_request);

        // Log the user in
        Auth::login($user);

        // Redirect to login page
        return redirect()->route('login')->with('success','Successfully registered user');
    }
}
