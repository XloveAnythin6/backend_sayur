@extends('layouts.admin')

@section('title', 'View Order')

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
                <i class="fas fa-shopping-cart text-green-600 mr-3"></i>
                Order #{{ $order->id }}
            </h1>
            <p class="mt-2 text-gray-600">Order details and customer information</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Information -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Order Details
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-28">Order ID:</span>
                <span class="text-sm font-semibold text-gray-900">#{{ $order->id }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-28">Status:</span>
                @if($order->status === 'pending')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-clock mr-1"></i>
                        Pending
                    </span>
                @elseif($order->status === 'processing')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-cog mr-1"></i>
                        Processing
                    </span>
                @elseif($order->status === 'delivered')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check mr-1"></i>
                        Delivered
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        <i class="fas fa-times mr-1"></i>
                        Cancelled
                    </span>
                @endif
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-28">Total:</span>
                <span class="text-lg font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-28">Items:</span>
                <span class="text-sm text-gray-900">{{ $order->orderItems->count() }} item{{ $order->orderItems->count() !== 1 ? 's' : '' }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-28">Ordered:</span>
                <span class="text-sm text-gray-900">{{ $order->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-28">Updated:</span>
                <span class="text-sm text-gray-900">{{ $order->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-user text-purple-600 mr-2"></i>
                Customer Info
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-20">Name:</span>
                <span class="text-sm text-gray-900">{{ $order->user->full_name }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-20">Username:</span>
                <span class="text-sm text-gray-900">{{ $order->user->username }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-500 w-20">Email:</span>
                <span class="text-sm text-gray-900">{{ $order->user->email }}</span>
            </div>
            @if($order->phone_number)
                <div class="flex items-center">
                    <span class="text-sm font-medium text-gray-500 w-20">Phone:</span>
                    <span class="text-sm text-gray-900">{{ $order->phone_number }}</span>
                </div>
            @endif
            @if($order->delivery_address)
                <div class="flex items-start">
                    <span class="text-sm font-medium text-gray-500 w-20 mt-1">Address:</span>
                    <span class="text-sm text-gray-900">{{ $order->delivery_address }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Delivery Information -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-truck text-orange-600 mr-2"></i>
                Delivery Info
            </h3>
        </div>
        <div class="p-6 space-y-4">
            @if($order->delivery_address)
                <div class="flex items-start">
                    <span class="text-sm font-medium text-gray-500 w-16 mt-1">Address:</span>
                    <span class="text-sm text-gray-900">{{ $order->delivery_address }}</span>
                </div>
            @else
                <p class="text-sm text-gray-500">No delivery address provided</p>
            @endif

            @if($order->phone_number)
                <div class="flex items-center">
                    <span class="text-sm font-medium text-gray-500 w-16">Phone:</span>
                    <span class="text-sm text-gray-900">{{ $order->phone_number }}</span>
                </div>
            @else
                <p class="text-sm text-gray-500">No phone number provided</p>
            @endif

            @if($order->notes)
                <div class="flex items-start">
                    <span class="text-sm font-medium text-gray-500 w-16 mt-1">Notes:</span>
                    <span class="text-sm text-gray-900">{{ $order->notes }}</span>
                </div>
            @else
                <p class="text-sm text-gray-500">No notes</p>
            @endif
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="mt-8 bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-utensils text-green-600 mr-2"></i>
            Order Items
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($order->orderItems as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $item->menuItem->name }}</div>
                            @if($item->menuItem->description)
                                <div class="text-sm text-gray-500">{{ Str::limit($item->menuItem->description, 40) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->menuItem->category->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $item->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($item->price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${{ number_format($item->quantity * $item->price, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-sm font-medium text-gray-900 text-right">
                        Order Total:
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                        ${{ number_format($order->total_amount, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Action Buttons -->
<div class="mt-8 flex items-center justify-end space-x-3">
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
        <i class="fas fa-arrow-left mr-2"></i>
        Back to Orders
    </a>
    <a href="{{ route('admin.orders.edit', $order) }}"
       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
        <i class="fas fa-edit mr-2"></i>
        Edit Order
    </a>
</div>
@endsection