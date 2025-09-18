<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCommentRequest;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with('users')->get();
        return view('comment.index', compact('comments'));
    }

    public function store(CreateCommentRequest $request)
    {
        $validatedRequest = $request->validated();
        // dd($validatedRequest);
        $user = User::where('UserName', 'admin')->first();

        $comments = Comment::create(
            [
                'NewsUUID' => $validatedRequest['NewsUUID'],
                'Description' => $validatedRequest['Description'],
                'Status' => 'A',
                'UserUUID' => $user->UserUUID
            ]
        );

        return redirect()->route('news.index')->with('success', 'Comments created successfully!');
    }

    // public function edit(Request $request, $newsuuid)
    // {
    //     $news = News::where('NewsUUID', $newsuuid)->first();
    //     return view('news.edit', compact('news'));
    // }

    // public function updateSave(UpdateNewsRequest $request, $newsuuid)
    // {
    //     $validatedRequest = $request->validated();

    //     $news = News::where('NewsUUID', $newsuuid)->first();
        
    //     $news->Title = $validatedRequest['Title'];
    //     $news->Description = $validatedRequest['Description'];
    //     $news->save();

    //     return redirect()->route('news.index')->with('success', 'News edited successfully!');
    // }
}
