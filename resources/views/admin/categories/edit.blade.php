@extends('layouts.admin')

@section('title', 'Edit Category')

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
                <i class="fas fa-edit text-blue-600 mr-3"></i>
                Edit Category
            </h1>
            <p class="mt-2 text-gray-600">Update category information</p>
        </div>
    </div>
</div>

<!-- Edit Form -->
<div class="max-w-2xl">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Category Information</h3>
        </div>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Category Name <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-300 @enderror"
                       id="name"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       placeholder="Enter category name"
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Icon -->
            @if($category->icon_path)
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Current Icon
                    </label>
                    <img src="{{ asset($category->icon_path) }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded-lg border border-gray-300">
                </div>
            @endif

            <!-- Icon Upload -->
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $category->icon_path ? 'Change Icon' : 'Icon' }}
                </label>
                <input type="file"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('icon') border-red-300 @enderror"
                       id="icon"
                       name="icon"
                       accept=".jpg,.jpeg,.png,.gif">
                @error('icon')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Optional icon for the category (JPEG, PNG, JPG, GIF - Max 2MB)</p>
            </div>

            <!-- Icon Path (Alternative) -->
            <div>
                <label for="icon_path" class="block text-sm font-medium text-gray-700 mb-2">
                    Or Icon Path
                </label>
                <input type="text"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('icon_path') border-red-300 @enderror"
                       id="icon_path"
                       name="icon_path"
                       value="{{ old('icon_path', $category->icon_path) }}"
                       placeholder="e.g., icons/vegetable.png">
                @error('icon_path')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Alternative: enter icon path manually</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.categories.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Categories
                </a>
                <a href="{{ route('admin.categories.show', $category) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    <i class="fas fa-eye mr-2"></i>
                    View Category
                </a>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <i class="fas fa-save mr-2"></i>
                    Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection