<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        return view('user.index');
    }

    public function store(CreateUserRequest $request){
        $validatedRequest = $request->validated();

        // dd($validatedRequest);

        $user = User::create([
            'UserName' => $validatedRequest['UserName'],
            'Password' => $validatedRequest['Password'],
            'Status' => 'A'
        ]);

        return redirect()->back()->with('success', 'User created successfully!');
    }
}
