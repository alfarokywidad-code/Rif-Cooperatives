<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display the authenticated customer's orders.
     */
    public function index(): View
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('cooperative')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display one order belonging to the authenticated customer.
     */
    public function show(Order $order): View
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        $order->load([
            'cooperative',
            'shippingZone',
            'items.product',
            'items.basket',
        ]);

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel a pending order and restore its reserved stock.
     */
    public function cancel(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order) {
            // Lock the customer's order.
            $lockedOrder = Order::whereKey($order->id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // Only pending orders can be cancelled.
            if ($lockedOrder->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'You can only cancel an order while it is pending.',
                ]);
            }

            $lockedOrder->load('items');

            $requiredStock = [];

            foreach ($lockedOrder->items as $item) {
                $snapshot = $item->stock_snapshot;

                // New orders contain a snapshot of all reserved products.
                if (is_array($snapshot) && count($snapshot) > 0) {
                    foreach ($snapshot as $productId => $quantity) {
                        $productId = (int) $productId;
                        $quantity = (int) $quantity;

                        if ($productId > 0 && $quantity > 0) {
                            $requiredStock[$productId] =
                                ($requiredStock[$productId] ?? 0) + $quantity;
                        }
                    }

                    continue;
                }

                // Compatibility with old direct-product orders.
                if ($item->product_id) {
                    $productId = (int) $item->product_id;

                    $requiredStock[$productId] =
                        ($requiredStock[$productId] ?? 0)
                        + (int) $item->quantity;

                    continue;
                }

                // An old basket order without a snapshot cannot be restored safely.
                throw ValidationException::withMessages([
                    'order' => 'Stock cannot be restored for this older basket order. Please contact the administration.',
                ]);
            }

            if (empty($requiredStock)) {
                throw ValidationException::withMessages([
                    'order' => 'No product stock was found to restore.',
                ]);
            }

            // Lock all products that need stock restoration.
            $products = Product::whereIn(
                'id',
                array_keys($requiredStock)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Restore each product's reserved quantity.
            foreach ($requiredStock as $productId => $quantity) {
                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'order' => 'A product from this order no longer exists. Please contact the administration.',
                    ]);
                }

                $product->increment('stock', $quantity);
            }

            // Change status only after stock restoration succeeds.
            $lockedOrder->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order cancelled and stock restored successfully.');
    }
}