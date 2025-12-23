<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::with('category');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $menuItems = $query->get();

        return $this->success($menuItems, 'Menu items retrieved successfully');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image_path' => 'nullable|string|max:255',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors()->first(), 400, $validator->errors());
        }

        // Note: Image upload logic would go here. For now, accepting string path as per requirement.

        $menuItem = MenuItem::create($request->all());

        return $this->success($menuItem, 'Menu item created successfully', 201);
    }

    public function show($id)
    {
        $menuItem = MenuItem::with('category')->find($id);

        if (!$menuItem) {
            return $this->error('Menu item not found', 404);
        }

        return $this->success($menuItem, 'Menu item details retrieved');
    }

    public function update(Request $request, $id)
    {
        $menuItem = MenuItem::find($id);

        if (!$menuItem) {
            return $this->error('Menu item not found', 404);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'sometimes|required|exists:categories,id',
            'name' => 'sometimes|required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'image_path' => 'nullable|string|max:255',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors()->first(), 400, $validator->errors());
        }

        $menuItem->update($request->all());

        return $this->success($menuItem, 'Menu item updated successfully');
    }

    public function destroy($id)
    {
        $menuItem = MenuItem::find($id);

        if (!$menuItem) {
            return $this->error('Menu item not found', 404);
        }

        $menuItem->delete();

        return $this->success(null, 'Menu item deleted successfully');
    }
}
