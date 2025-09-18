<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('users')->get();
        return view('news.index', compact('news'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(CreateNewsRequest $request)
    {
        $validatedRequest = $request->validated();

        $user = User::where('UserName', 'admin')->first();

        $news = News::create(
            [
                'Title' => $validatedRequest['Title'],
                'Description' => $validatedRequest['Description'],
                'Status' => 'A',
                'UserUUID' => $user->UserUUID

            ]
        );

        return redirect()->route('news.index')->with('success', 'News created successfully!');
    }

    public function edit(Request $request, $newsuuid)
    {
        $news = News::where('NewsUUID', $newsuuid)->first();
        return view('news.edit', compact('news'));
    }

    public function updateSave(UpdateNewsRequest $request, $newsuuid)
    {
        $validatedRequest = $request->validated();

        $news = News::where('NewsUUID', $newsuuid)->first();
        
        $news->Title = $validatedRequest['Title'];
        $news->Description = $validatedRequest['Description'];
        $news->save();

        return redirect()->route('news.index')->with('success', 'News edited successfully!');
    }
}
