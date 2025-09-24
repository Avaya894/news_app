<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyNewsRequest;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    // Index() -> Lists all the news items
    public function index()
    {
        // Debug code
        // dd([
        //     'auth_user' => Auth::user(),
        //     'auth_id' => Auth::id(),
        //     'session_all' => session()->all()
        // ]);
        // Get all available news items
        $news = News::with('users')->get();

        // Return the view('news.index') with the news data
        return view('news.index', compact('news'));
    }

    // Show() -> Shows the given news
    public function show(Request $request, $newsuuid)
    {
        // Get all available news items
        $newsItem = News::with('users')->where('NewsUUID', $newsuuid)->first();

        // Return the view('news.index') with the news data
        return view('news.show', ['newsItem' => $newsItem]);
    }

    // Create() -> Shows the form to create news item
    public function create()
    {
        return view('news.create');
    }

    // Store() -> Creates a new news item
    public function store(StoreNewsRequest $request)
    {
        // Validates the request data (Title, Description)
        $validatedRequest = $request->validated();

        $currentUser = Auth::user()->UserUUID;

        // // Gets the UserUUID for the given 'UserName' (currently hardcoded to 'admin')
        // $user = User::where('UserUUID', $currentUser)->first();

        // Create the news item in the database
        $news = News::create(
            [
                'Title' => $validatedRequest['Title'],
                'Description' => $validatedRequest['Description'],
                'Status' => 'On',
                'UserUUID' => $currentUser,
                'Publish' => $validatedRequest['Publish']
            ]
        );

        return redirect()->route('news.index')->with('success', 'News created successfully!');
    }

    // Edit() -> Shows the form to edit a news item
    public function edit(Request $request, $newsuuid)
    {
        // Gets the news item for the given NewsUUID
        $news = News::where('NewsUUID', $newsuuid)->first();

        // Return view(news.edit) with the news data
        return view('news.edit', compact('news'));
    }

    // Update() -> Updates the news item in the database
    public function update(UpdateNewsRequest $request, $newsuuid)
    {
        // Validates the request data (Title, Description)
        $validatedRequest = $request->validated();

        // Gets the news item for the given NewsUUID
        $news = News::where('NewsUUID', $newsuuid)->first();

        // Update the news item with new data
        $news->Title = $validatedRequest['Title'];
        $news->Description = $validatedRequest['Description'];
        $news->Publish = $validatedRequest['Publish'];

        $news->save();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News edited successfully!');
    }

    public function destroy(DestroyNewsRequest $request)
    {
        // Validates the request data (NewsUUID)
        $validatedRequest = $request->validated();

        // Get the news for the given NewsUUID
        $news = News::where('NewsUUID', $validatedRequest['NewsUUID'])->first();

        // Soft delete the news
        $news->delete();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News deleted successfully!');
    }
}
