<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('menuItems')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'icon' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'icon_path' => 'nullable|string|max:255',
        ]);

        // Ensure only one icon method is used
        if ($request->hasFile('icon') && $request->filled('icon_path')) {
            return back()->withErrors(['icon' => 'Please use either file upload or icon path, not both.'])->withInput();
        }

        $data = $request->all();

        // Handle icon upload
        if ($request->hasFile('icon')) {
            $iconName = time() . '_' . $request->file('icon')->getClientOriginalName();
            $request->file('icon')->storeAs('public/categories', $iconName);
            $data['icon_path'] = '/storage/categories/' . $iconName;
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::with('menuItems')->findOrFail($id);
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'icon' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'icon_path' => 'nullable|string|max:255',
        ]);

        // Ensure only one icon method is used
        if ($request->hasFile('icon') && $request->filled('icon_path')) {
            return back()->withErrors(['icon' => 'Please use either file upload or icon path, not both.'])->withInput();
        }

        $category = Category::findOrFail($id);
        $data = $request->all();

        // Handle icon upload
        if ($request->hasFile('icon')) {
            // Delete old icon if exists
            if ($category->icon_path) {
                $oldIconPath = storage_path('app/public' . $category->icon_path);
                if (file_exists($oldIconPath) && is_file($oldIconPath)) {
                    @unlink($oldIconPath);
                }
            }

            $iconName = time() . '_' . $request->file('icon')->getClientOriginalName();
            $request->file('icon')->storeAs('public/categories', $iconName);
            $data['icon_path'] = '/storage/categories/' . $iconName;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        // Check if category has menu items
        if ($category->menuItems()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category with existing menu items.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
