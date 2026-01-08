<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the user's orders.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Order::with(['orderItems.menuItem', 'user'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return $this->success('Orders retrieved successfully', $orders);
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
            'delivery_address' => 'nullable|string|max:500',
            'phone_number' => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        $totalAmount = 0;
        $orderItems = [];

        DB::beginTransaction();
        try {
            // Calculate total and validate items
            foreach ($request->items as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_item_id']);

                if (!$menuItem->is_available) {
                    throw ValidationException::withMessages([
                        'items' => "Menu item '{$menuItem->name}' is not available for order."
                    ]);
                }

                $quantity = $item['quantity'];
                $price = $menuItem->price;
                $subtotal = $price * $quantity;

                $totalAmount += $subtotal;

                $orderItems[] = [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => Order::STATUS_PENDING,
                'notes' => $request->notes,
                'delivery_address' => $request->delivery_address,
                'phone_number' => $request->phone_number,
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            DB::commit();

            // Load relationships for response
            $order->load(['orderItems.menuItem', 'user']);

            return $this->success('Order created successfully', $order, 201);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();

        $order = Order::with(['orderItems.menuItem', 'user'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return $this->success('Order retrieved successfully', $order);
    }

    /**
     * Update the specified order (limited to status updates for users).
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'sometimes|in:cancelled', // Users can only cancel orders
            'notes' => 'sometimes|string|max:500',
            'delivery_address' => 'sometimes|string|max:500',
            'phone_number' => 'sometimes|string|max:20',
        ]);

        $user = $request->user();

        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Only allow status update to cancelled for pending orders
        if ($request->has('status')) {
            if ($order->status !== Order::STATUS_PENDING) {
                return $this->error('Cannot cancel order that is not pending', 400);
            }
            $order->status = Order::STATUS_CANCELLED;
        }

        $order->fill($request->only(['notes', 'delivery_address', 'phone_number']));
        $order->save();

        $order->load(['orderItems.menuItem', 'user']);

        return $this->success('Order updated successfully', $order);
    }

    /**
     * Remove the specified order (soft delete or cancel).
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();

        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', Order::STATUS_PENDING)
            ->firstOrFail();

        $order->update(['status' => Order::STATUS_CANCELLED]);

        return $this->success('Order cancelled successfully');
    }

    /**
     * Admin: Get all orders with filtering
     */
    public function adminIndex(Request $request)
    {
        $query = Order::with(['orderItems.menuItem', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(15);

        return $this->success('Orders retrieved successfully', $orders);
    }

    /**
     * Admin: Update order status
     */
    public function adminUpdateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        $order->load(['orderItems.menuItem', 'user']);

        return $this->success('Order status updated successfully', $order);
    }
}
