<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyCategoryRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Gets all available categories
        $categories = Category::all();

        // Returns view('categories.index) with $categories list
        return view('categories.index', compact('categories'));
    }

    // Show() -> Shows the given Category
    public function show(Category $category)
    {
        // Returns view('categories.show) with $category
        return view('categories.show', compact('category'));
    }

    // Shows the form to create Category
    public function create(Request $request)
    {
        // Shows the create Category form
        return view('categories.create');
    }

    // Store() -> Creates new Category
    public function store(StoreCategoryRequest $request)
    {
        // Validates the request data (Category, Tags)
        $validated_data = $request->validated();

        // Creates the category in the database
        $category = Category::create([
            'Category' => $validated_data['Category'],
            'Tags' => $validated_data['Tags']
        ]);

        // Redirect to view('news.index')
        return redirect()->route('category.index')->with('success', 'Category created successfully!');
    }

    // Edit() -> Shows the form edit Category
    public function edit(Category $category)
    {
        // Shows the edit form
        return view('categories.edit', compact('category'));
    }

    // Update() -> Updates the Category 
    public function update(UpdateCategoryRequest $request, Category $categories)
    {
        // Validates the request data (Category, Tags)
        $validatedRequest = $request->validated();

        // dd($category);
        // Update the category with new data
        $categories->Category = $validatedRequest['Category'];
        $categories->Tags = $validatedRequest['Tags'];
        $categories->save();

        // Redirect to view('category.index')
        return redirect()->route('category.index')->with('success', 'Category edited successfully!');

    }

    // Delete() -> Soft deletes a Category
    public function destroy(Category $category)
    {
        // Soft delete the category
        $category->delete();

        // Redirect to view('category.index')
        return redirect()->route('category.index')->with('success', 'Category deleted successfully!');
    }
}
