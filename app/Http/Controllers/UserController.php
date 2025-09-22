<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Index() -> Lists all the users
    public function index(){
        return view('auth.index');
    }

    // Store() -> Creates a new user 
    public function store(CreateUserRequest $request){
        // Validates the request data (Username, Password)
        $validatedRequest = $request->validated();

        // Creates new user in the database
        $user = User::create([
            'UserName' => $validatedRequest['UserName'],
            'Password' => Hash::make($validatedRequest['Password']),
            'Status' => 'A'
        ]);

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'User created successfully!');
    }
}
