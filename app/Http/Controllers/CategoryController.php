<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('admin.create_category');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:categories,name',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    $data = $request->only(['name', 'description']);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
        $data['image'] = $imagePath;
    }

    Category::create($data);

    return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
}


    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        return view('admin.edit_category', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required|unique:categories,name,' . $category->id,
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
    ]);

    $data = $request->only(['name', 'description']);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
        $data['image'] = $imagePath;
    }

    $category->update($data);

    return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
}
public function show(Category $category)
    {
        return view('admin.show_category', compact('category'));
    }


    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
{
    // Optionally delete the image file from storage
    if ($category->image && \Storage::disk('public')->exists($category->image)) {
        \Storage::disk('public')->delete($category->image);
    }

    $category->delete();

    return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
}

}