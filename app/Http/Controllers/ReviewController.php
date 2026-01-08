<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\MenuItem;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of reviews for a menu item.
     */
    public function index(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
        ]);

        $reviews = Review::with(['user', 'menuItem'])
            ->where('menu_item_id', $request->menu_item_id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->success('Reviews retrieved successfully', $reviews);
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $user = $request->user();

        // Check if user already reviewed this menu item
        $existingReview = Review::where('user_id', $user->id)
            ->where('menu_item_id', $request->menu_item_id)
            ->first();

        if ($existingReview) {
            throw ValidationException::withMessages([
                'menu_item_id' => 'You have already reviewed this menu item.'
            ]);
        }

        $review = Review::create([
            'user_id' => $user->id,
            'menu_item_id' => $request->menu_item_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $review->load(['user', 'menuItem']);

        return $this->success('Review created successfully', $review, 201);
    }

    /**
     * Display the specified review.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();

        $review = Review::with(['user', 'menuItem'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return $this->success('Review retrieved successfully', $review);
    }

    /**
     * Update the specified review.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'rating' => 'sometimes|integer|min:1|max:5',
            'comment' => 'sometimes|string|max:500',
        ]);

        $user = $request->user();

        $review = Review::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $review->update($request->only(['rating', 'comment']));
        $review->load(['user', 'menuItem']);

        return $this->success('Review updated successfully', $review);
    }

    /**
     * Remove the specified review.
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();

        $review = Review::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $review->delete();

        return $this->success('Review deleted successfully');
    }

    /**
     * Get user's reviews
     */
    public function userReviews(Request $request)
    {
        $user = $request->user();

        $reviews = Review::with(['menuItem'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->success('User reviews retrieved successfully', $reviews);
    }

    /**
     * Admin: Get all reviews with filtering
     */
    public function adminIndex(Request $request)
    {
        $query = Review::with(['user', 'menuItem'])
            ->orderBy('created_at', 'desc');

        // Filter by menu item
        if ($request->has('menu_item_id') && $request->menu_item_id) {
            $query->where('menu_item_id', $request->menu_item_id);
        }

        // Filter by rating
        if ($request->has('rating') && $request->rating) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->paginate(15);

        return $this->success('Reviews retrieved successfully', $reviews);
    }

    /**
     * Admin: Delete review
     */
    public function adminDestroy(string $id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return $this->success('Review deleted successfully');
    }
}
