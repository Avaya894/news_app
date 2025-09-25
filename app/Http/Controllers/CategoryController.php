<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroycategoryRequest;
use App\Http\Requests\StorecategoryRequest;
use App\Http\Requests\UpdatecategoryRequest;
use App\Models\category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function index()
    {
        // Gets all available categories
        $categories = category::all();

        // Returns view('categories.index) with $categories list
        return view('categories.index', compact('categories'));
    }

    // Show() -> Shows the given category
    public function show(category $category)
    {
        // Returns view('categories.show) with $category
        return view('categories.show', compact('category'));
    }

    // Shows the form to create category
    public function create(Request $request)
    {
        // Shows the create category form
        return view('categories.create');
    }

    // Store() -> Creates new category
    public function store(StorecategoryRequest $request)
    {
        // Validates the request data (category, tags)
        $validated_data = $request->validated();

        // Creates the category in the database
        $category = category::create([
            'category' => $validated_data['category'],
            'tags' => $validated_data['tags']
        ]);

        // Redirect to view('news.index')
        return redirect()->route('category.index')->with('success', 'category created successfully!');
    }

    // Edit() -> Shows the form edit category
    public function edit(category $category)
    {
        // Shows the edit form
        return view('categories.edit', compact('category'));
    }

    // Update() -> Updates the category 
    public function update(UpdatecategoryRequest $request, category $categories)
    {
        // Validates the request data (category, tags)
        $validatedRequest = $request->validated();

        // dd($category);
        // Update the category with new data
        $categories->category = $validatedRequest['category'];
        $categories->tags = $validatedRequest['tags'];
        $categories->save();

        // Redirect to view('category.index')
        return redirect()->route('category.index')->with('success', 'category edited successfully!');

    }

    // Delete() -> Soft deletes a category
    public function destroy(category $category)
    {
        // Soft delete the category
        $category->delete();

        // Redirect to view('category.index')
        return redirect()->route('category.index')->with('success', 'category deleted successfully!');
    }
}
