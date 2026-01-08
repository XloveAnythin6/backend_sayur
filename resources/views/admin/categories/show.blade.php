@extends('layouts.admin')

@section('title', 'View Category')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center">
        <a href="{{ route('admin.categories.index') }}"
           class="mr-4 p-2 rounded-full bg-gray-100 hover:bg-gray-200 transition duration-150 ease-in-out">
            <i class="fas fa-arrow-left text-gray-600"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-tag text-green-600 mr-3"></i>
                {{ $category->name }}
            </h1>
            <p class="mt-2 text-gray-600">Category details and associated menu items</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Category Information -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Category Information
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Name:</span>
                <span class="text-sm text-gray-900">{{ $category->name }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Icon:</span>
                <span class="text-sm text-gray-900">{{ $category->icon_path ?: 'No icon set' }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Created:</span>
                <span class="text-sm text-gray-900">{{ $category->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Updated:</span>
                <span class="text-sm text-gray-900">{{ $category->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-purple-600 mr-2"></i>
                Statistics
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Menu Items:</span>
                <span class="text-lg font-semibold text-gray-900">{{ $category->menuItems->count() }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Available Items:</span>
                <span class="text-lg font-semibold text-green-600">{{ $category->menuItems->where('is_available', true)->count() }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Unavailable Items:</span>
                <span class="text-lg font-semibold text-red-600">{{ $category->menuItems->where('is_available', false)->count() }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Menu Items in this Category -->
<div class="mt-8 bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-utensils text-orange-600 mr-2"></i>
                Menu Items in this Category
            </h3>
            <a href="{{ route('admin.menu-items.create') }}?category_id={{ $category->id }}"
               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                <i class="fas fa-plus mr-2"></i>
                Add Item
            </a>
        </div>
    </div>

    @if($category->menuItems->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($category->menuItems as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                @if($item->description)
                                    <div class="text-sm text-gray-500">{{ Str::limit($item->description, 50) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                ${{ number_format($item->price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->is_available)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>
                                        Available
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times mr-1"></i>
                                        Unavailable
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.menu-items.show', $item) }}"
                                       class="text-indigo-600 hover:text-indigo-900 p-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.menu-items.edit', $item) }}"
                                       class="text-yellow-600 hover:text-yellow-900 p-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="px-6 py-12 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-utensils text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No menu items found</h3>
                <p class="text-gray-500 mb-4">This category doesn't have any menu items yet.</p>
                <a href="{{ route('admin.menu-items.create') }}?category_id={{ $category->id }}"
                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fas fa-plus mr-2"></i>
                    Add First Item
                </a>
            </div>
        </div>
    @endif
</div>

<!-- Action Buttons -->
<div class="mt-8 flex items-center justify-end space-x-3">
    <a href="{{ route('admin.categories.index') }}"
       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
        <i class="fas fa-arrow-left mr-2"></i>
        Back to Categories
    </a>
    <a href="{{ route('admin.categories.edit', $category) }}"
       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
        <i class="fas fa-edit mr-2"></i>
        Edit Category
    </a>
</div>
@endsection