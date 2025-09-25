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
        $news = News::with('users')->get();

        // Return the view('news.index') with the news data
        return view('news.index', compact('news'));
    }

    // Show() -> Shows the given news
    public function show(News $news)
    {
        return view('news.show', compact('news'));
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

        // Gets the user_id for the current User
        $currentUser = Auth::user()->user_id;

        // Create the news item in the database
        $news = News::create(
            [
                'title' => $validatedRequest['title'],
                'description' => $validatedRequest['description'],
                'user_id' => $currentUser,
                'publish' => $validatedRequest['publish']
            ]
        );

        return redirect()->route('news.index')->with('success', 'News created successfully!');
    }

    // Edit() -> Shows the form to edit a news item
    public function edit(News $news)
    {
        return view('news.edit', compact('news'));
    }

    // Update() -> Updates the news item in the database
    public function update(UpdateNewsRequest $request, News $news)
    {
        // Validates the request data (title, description)
        $validatedRequest = $request->validated();

        // Update the news item with new data
        $news->title = $validatedRequest['title'];
        $news->description = $validatedRequest['description'];
        $news->publish = $validatedRequest['publish'];

        $news->save();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News edited successfully!');
    }

    public function updatePublishstatus(UpdateNewsRequest $request, News $news)
    {
        // Update the news::status 
        $news->update([
            'status' => $request->status ? 'On' : 'Off',
        ]);

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News status edited successfully!');
    }


    public function destroy(News $news)
    {
        // Soft delete the news
        $news->delete();

        // Redirect to view('news.index')
        return redirect()->route('news.index')->with('success', 'News deleted successfully!');
    }
}
