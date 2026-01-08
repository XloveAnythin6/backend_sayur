@extends('layouts.admin')

@section('title', 'Edit Order')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center">
        <a href="{{ route('admin.orders.index') }}"
           class="mr-4 p-2 rounded-full bg-gray-100 hover:bg-gray-200 transition duration-150 ease-in-out">
            <i class="fas fa-arrow-left text-gray-600"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-edit text-blue-600 mr-3"></i>
                Edit Order #{{ $order->id }}
            </h1>
            <p class="mt-2 text-gray-600">Update order status and delivery information</p>
        </div>
    </div>
</div>

<!-- Edit Form -->
<div class="max-w-4xl">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Order Information</h3>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Order Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Order Status <span class="text-red-500">*</span>
                </label>
                <select class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-300 @enderror"
                        id="status" name="status" required>
                    <option value="pending" {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ old('status', $order->status) === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="delivered" {{ old('status', $order->status) === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Update the current status of this order</p>
            </div>

            <!-- Delivery Address -->
            <div>
                <label for="delivery_address" class="block text-sm font-medium text-gray-700 mb-2">
                    Delivery Address
                </label>
                <textarea class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('delivery_address') border-red-300 @enderror"
                          id="delivery_address"
                          name="delivery_address"
                          rows="3"
                          placeholder="Enter delivery address">{{ old('delivery_address', $order->delivery_address) }}</textarea>
                @error('delivery_address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number
                </label>
                <input type="tel"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('phone_number') border-red-300 @enderror"
                       id="phone_number"
                       name="phone_number"
                       value="{{ old('phone_number', $order->phone_number) }}"
                       placeholder="Enter phone number">
                @error('phone_number')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Order Notes
                </label>
                <textarea class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-300 @enderror"
                          id="notes"
                          name="notes"
                          rows="3"
                          placeholder="Add any notes about this order">{{ old('notes', $order->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Internal notes for order processing</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Orders
                </a>
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    <i class="fas fa-eye mr-2"></i>
                    View Order
                </a>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <i class="fas fa-save mr-2"></i>
                    Update Order
                </button>
            </div>
        </form>
    </div>
</div>
@endsection