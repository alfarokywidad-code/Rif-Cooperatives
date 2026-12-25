<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Store a review for an item in a delivered order.
     */
    public function store(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();

        // The customer can only review their own order.
        abort_unless($order->user_id === $user->id, 404);

        // Reviews are only allowed after delivery.
        if ($order->status !== 'delivered') {
            return back()->withErrors([
                'review' => 'You can only review items from delivered orders.',
            ]);
        }

        $validated = $request->validate([
            'order_item_id' => [
                'required',
                'integer',
                'exists:order_items,id',
            ],
            'rating' => [
                'required',
                'integer',
                'between:1,5',
            ],
            'comment' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // Ensure the selected item belongs to this order.
        $item = $order->items()
            ->whereKey($validated['order_item_id'])
            ->firstOrFail();

        // An order item must represent either a product or a basket.
        if (
            ($item->product_id && $item->basket_id) ||
            (!$item->product_id && !$item->basket_id)
        ) {
            abort(422, 'Invalid order item.');
        }

        // Prevent duplicate reviews for the same item in this order.
        $duplicateQuery = Review::where('user_id', $user->id)
            ->where('order_id', $order->id);

        if ($item->product_id) {
            $duplicateQuery->where('product_id', $item->product_id)
                ->whereNull('basket_id');
        } else {
            $duplicateQuery->where('basket_id', $item->basket_id)
                ->whereNull('product_id');
        }

        if ($duplicateQuery->exists()) {
            return back()->withErrors([
                'review' => 'You have already reviewed this item.',
            ]);
        }

        Review::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'product_id' => $item->product_id,
            'basket_id' => $item->basket_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Thank you! Your review has been submitted.');
    }
}
