<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Index() -> Lists all the users
    public function index(){
        // Get all the available users
        $users = User::all();

        // Return view('auth.index')
        return view('auth.index', compact('users'));
    }

    // Store() -> Creates a new user 
    public function store(StoreUserRequest $request){
        // Validates the request data (Username, password)
        $validatedRequest = $request->validated();

        // Creates new user in the database
        $user = User::create([
            'username' => $validatedRequest['username'],
            'password' => Hash::make($validatedRequest['password']),
            'status' => 'On'
        ]);

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'User created successfully!');
    }
}
