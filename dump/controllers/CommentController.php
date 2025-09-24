<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyCommentRequest;
use App\Http\Requests\FetchCommentRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Index() -> Lists all comments 
    public function index()
    {
        $comments = Comment::with('users')->get();
        return view('comments.index', compact('comments'));
    }

    // Store() -> Creates a new comment for a news item
    public function store(StoreCommentRequest $request)
    {
        // Validates the request data (NewsUUID, UserName, Description)
        $validatedRequest = $request->validated();

        // Gets the UserUUID for the given 'UserName' (currently hardcoded to 'admin')
        $user = User::where('UserName', $validatedRequest['UserName'])->first();

        // Create the comment in the database
        $comments = Comment::create(
            [
                'NewsUUID' => $validatedRequest['NewsUUID'],
                'Description' => $validatedRequest['Description'],
                'Status' => 'On',
                'UserUUID' => $user->UserUUID
            ]
        );

        // Redirect to news index with success message
        return redirect()->route('news.index')->with('success', 'Comments created successfully!');
    }


    // Show() -> Show the comment with given CommentUUID
    public function show(Request $request, $commentuuid)
    {
        // Get the comment for the given CommentUUID
        $comment = Comment::with('users')->where('CommentUUID', $commentuuid)->first();

        // Return the view('comments.show)
        return view('comments.show', compact('comment'));
    }

    // Edit() -> Show the form to edit Comment
    public function edit(Request $request, $commentuuid)
    {
        // Get the comment for the given CommentUUID
        $comment = Comment::with('users')->where('CommentUUID', $commentuuid)->first();

        // Shows the edit form
        return view('comments.edit', compact('comment'));
    }

    // Update() -> Updates the comment 
    public function update(UpdateCommentRequest $request)
    {
        // Validates the request data (NewUUID, Description)
        $validatedRequest = $request->validated();

        // Gets the comment item for the given NewsUUID
        $comment = Comment::where('NewsUUID', $validatedRequest['NewsUUID'])->first();

        // Update the comment item with new data
        $comment->Description = $validatedRequest['Description'];
        $comment->save();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'Comment edited successfully!');
    }

    // Delete() -> Soft deletes a Comment
    public function destroy(DestroyCommentRequest $request)
    {
        // Validates the request data (CommentUUID)
        $validatedRequest = $request->validated();

        // Debug
        // dd($validatedRequest);
        // Get the comment for the given CommentUUID
        $comment = Comment::where('CommentUUID', $validatedRequest['CommentUUID'])->first();

        // Soft delete the comment
        $comment->delete();

        // Redirect to view('news.index')
        return redirect()->route('comment.index')->with('success', 'Comment deleted successfully!');
    }
}
