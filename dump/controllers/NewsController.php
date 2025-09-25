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
        $newsItem = News::with('users')->where('news_id', $newsuuid)->first();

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
        // Validates the request data (title, description)
        $validatedRequest = $request->validated();

        $currentUser = Auth::user()->user_id;

        // // Gets the user_id for the given 'username' (currently hardcoded to 'admin')
        // $user = User::where('user_id', $currentUser)->first();

        // Create the news item in the database
        $news = News::create(
            [
                'title' => $validatedRequest['title'],
                'description' => $validatedRequest['description'],
                'status' => 'On',
                'user_id' => $currentUser,
                'publish' => $validatedRequest['publish']
            ]
        );

        return redirect()->route('news.index')->with('success', 'News created successfully!');
    }

    // Edit() -> Shows the form to edit a news item
    public function edit(Request $request, $newsuuid)
    {
        // Gets the news item for the given news_id
        $news = News::where('news_id', $newsuuid)->first();

        // Return view(news.edit) with the news data
        return view('news.edit', compact('news'));
    }

    // Update() -> Updates the news item in the database
    public function update(UpdateNewsRequest $request, $newsuuid)
    {
        // Validates the request data (title, description)
        $validatedRequest = $request->validated();

        // Gets the news item for the given news_id
        $news = News::where('news_id', $newsuuid)->first();

        // Update the news item with new data
        $news->title = $validatedRequest['title'];
        $news->description = $validatedRequest['description'];
        $news->publish = $validatedRequest['publish'];

        $news->save();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News edited successfully!');
    }

    public function destroy(DestroyNewsRequest $request)
    {
        // Validates the request data (news_id)
        $validatedRequest = $request->validated();

        // Get the news for the given news_id
        $news = News::where('news_id', $validatedRequest['news_id'])->first();

        // Soft delete the news
        $news->delete();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News deleted successfully!');
    }
}
