<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroycategoryRequest;
use App\Http\Requests\StorecategoryRequest;
use App\Http\Requests\UpdatecategoryRequest;
use App\Models\category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function index(){

        // Gets all available categories
        $categories = category::all();

        // Returns view('categories.index) with $categories list
        return view('categories.index', compact('categories'));
    }
    // Show() -> Shows the given category
    public function show(Request $request, $category_id){

        // Gets the given category
        $category = category::where('category_id', $category_id)->first();

        // Returns view('categories.show) with $category
        return view('categories.show', ['category' => $category]);
    }

    // Shows the form to create category
    public function create(Request $request){
        // Shows the create category form
        return view('categories.create');
    }

    // Store() -> Creates new category
    public function store(StorecategoryRequest $request){
        // Validates the request data (category, tags)
        $validated_data = $request->validated();
        
        // Creates the category in the database
        $category = category::create([
            'category' => $validated_data['category'],
            'tags'=> $validated_data['tags'],
            'status' => 'On'
        ]);

        // Redirect to view('news.index')
        return redirect()->route('category.index')->with('success', 'category created successfully!');
    }

    // Edit() -> Shows the form edit category
    public function edit(Request $request, $category_id){
        // Get the category for the given CategorUUID
        $category = category::where('category_id', $category_id)->first();
        
        // Shows the edit form
        return view('categories.edit', compact('category'));
    }

    // Update() -> Updates the category 
    public function update(UpdatecategoryRequest $request, $category_id){
        // Validates the request data (category, tags)
        $validatedRequest = $request->validated();
        
        // Get the category for the given CategorUUID
        $category = category::where('category_id', $category_id)->first();

        // dd($category);
        // Update the category with new data
        $category->category = $validatedRequest['category'];
        $category->tags = $validatedRequest['tags'];
        $category->save();

        // Redirect to view('category.index')
        return redirect()->route('category.index')->with('success', 'category edited successfully!');
    }

    // Delete() -> Soft deletes a category
    public function destroy(DestroycategoryRequest $request){
        // Validates the request data (category, tags)
        $validatedRequest = $request->validated();
        
        // Get the category for the given CategorUUID
        $category = category::where('category_id', $validatedRequest['category_id'])->first();

        // Soft delete the category
        $category->delete();

        // Redirect to view('category.index')
        return redirect()->route('category.index')->with('success', 'category edited successfully!');
    }
}
