<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menuItems = MenuItem::with(['category', 'reviews'])
            ->withCount('orderItems')
            ->paginate(15);
        return view('admin.menu-items.index', compact('menuItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.menu-items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'image_path' => 'nullable|string|max:255',
            'is_available' => 'boolean',
        ]);

        // Ensure only one image method is used
        if ($request->hasFile('image') && $request->filled('image_path')) {
            return back()->withErrors(['image' => 'Please use either file upload or image path, not both.'])->withInput();
        }

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->storeAs('public/menu-items', $imageName);
            $data['image_path'] = '/storage/menu-items/' . $imageName;
        }

        MenuItem::create($data);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menuItem = MenuItem::with(['category', 'reviews', 'orderItems'])->findOrFail($id);
        return view('admin.menu-items.show', compact('menuItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $categories = Category::all();
        return view('admin.menu-items.edit', compact('menuItem', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'image_path' => 'nullable|string|max:255',
            'is_available' => 'boolean',
        ]);

        // Ensure only one image method is used
        if ($request->hasFile('image') && $request->filled('image_path')) {
            return back()->withErrors(['image' => 'Please use either file upload or image path, not both.'])->withInput();
        }

        $menuItem = MenuItem::findOrFail($id);
        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menuItem->image_path) {
                $oldImagePath = storage_path('app/public' . $menuItem->image_path);
                if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->storeAs('public/menu-items', $imageName);
            $data['image_path'] = '/storage/menu-items/' . $imageName;
        }

        $menuItem->update($data);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        // Check if menu item has orders
        if ($menuItem->orderItems()->count() > 0) {
            return redirect()->route('admin.menu-items.index')
                ->with('error', 'Cannot delete menu item with existing orders.');
        }

        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
