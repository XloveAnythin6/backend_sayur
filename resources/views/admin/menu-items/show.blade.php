@extends('layouts.admin')

@section('title', 'View Menu Item')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center">
        <a href="{{ route('admin.menu-items.index') }}"
           class="mr-4 p-2 rounded-full bg-gray-100 hover:bg-gray-200 transition duration-150 ease-in-out">
            <i class="fas fa-arrow-left text-gray-600"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-utensils text-green-600 mr-3"></i>
                {{ $menuItem->name }}
            </h1>
            <p class="mt-2 text-gray-600">Menu item details and order history</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Menu Item Information -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Item Information
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Name:</span>
                <span class="text-sm text-gray-900">{{ $menuItem->name }}</span>
            </div>
            <div class="flex items-start">
                <span class="text-sm font-medium text-gray-500 w-24 mt-1">Description:</span>
                <span class="text-sm text-gray-900">{{ $menuItem->description ?: 'No description' }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Price:</span>
                <span class="text-sm font-semibold text-gray-900">${{ number_format($menuItem->price, 2) }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Category:</span>
                <span class="text-sm text-gray-900">{{ $menuItem->category->name }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Status:</span>
                @if($menuItem->is_available)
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
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Image:</span>
                <span class="text-sm text-gray-900">{{ $menuItem->image_path ?: 'No image set' }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Created:</span>
                <span class="text-sm text-gray-900">{{ $menuItem->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-24">Updated:</span>
                <span class="text-sm text-gray-900">{{ $menuItem->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-purple-600 mr-2"></i>
                Order Statistics
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Total Ordered:</span>
                <span class="text-lg font-semibold text-gray-900">{{ $menuItem->orderItems->sum('quantity') }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Revenue:</span>
                <span class="text-lg font-semibold text-green-600">${{ number_format($menuItem->orderItems->sum(function($item) { return $item->quantity * $item->price; }), 2) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">In Orders:</span>
                <span class="text-lg font-semibold text-blue-600">{{ $menuItem->orderItems->count() }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Avg. Price:</span>
                <span class="text-lg font-semibold text-gray-900">${{ $menuItem->orderItems->count() > 0 ? number_format($menuItem->orderItems->avg('price'), 2) : '0.00' }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="mt-8 bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-shopping-cart text-orange-600 mr-2"></i>
            Recent Orders Containing This Item
        </h3>
    </div>

    @if($menuItem->orderItems->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($menuItem->orderItems->sortByDesc('created_at')->take(10) as $orderItem)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #{{ $orderItem->order->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $orderItem->order->user->full_name }}</div>
                                <div class="text-sm text-gray-500">{{ $orderItem->order->user->username }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $orderItem->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                ${{ number_format($orderItem->price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $orderItem->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($orderItem->order->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($orderItem->order->status === 'processing')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Processing
                                    </span>
                                @elseif($orderItem->order->status === 'delivered')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Delivered
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Cancelled
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($menuItem->orderItems->count() > 10)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-center">
                <p class="text-sm text-gray-500">Showing 10 most recent orders. Total of {{ $menuItem->orderItems->count() }} orders found.</p>
            </div>
        @endif
    @else
        <div class="px-6 py-12 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-shopping-cart text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No orders found</h3>
                <p class="text-gray-500">This item hasn't been ordered yet.</p>
            </div>
        </div>
    @endif
</div>

<!-- Action Buttons -->
<div class="mt-8 flex items-center justify-end space-x-3">
    <a href="{{ route('admin.menu-items.index') }}"
       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
        <i class="fas fa-arrow-left mr-2"></i>
        Back to Menu Items
    </a>
    <a href="{{ route('admin.menu-items.edit', $menuItem) }}"
       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
        <i class="fas fa-edit mr-2"></i>
        Edit Item
    </a>
</div>
@endsection