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
    // Display the authenticated customer's orders.
    public function index(): View
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('cooperative')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Display one order belonging to the authenticated customer.
    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load([
            'cooperative',
            'shippingZone',
            'items',
        ]);

        return view('orders.show', compact('order'));
    }

    // Cancel a pending order and restore its reserved stock.
    public function cancel(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'لا يمكن إلغاء الطلب إلا إذا كانت حالته قيد الانتظار.',
                ]);
            }

            $order->load('items');

            $requiredStock = [];

            foreach ($order->items as $item) {
                $snapshot = $item->stock_snapshot;

                if (is_array($snapshot) && count($snapshot) > 0) {
                    foreach ($snapshot as $productId => $quantity) {
                        $productId = (int) $productId;
                        $quantity = (int) $quantity;

                        if ($productId > 0 && $quantity > 0) {
                            $requiredStock[$productId] =
                                ($requiredStock[$productId] ?? 0) + $quantity;
                        }
                    }
                } elseif ($item->product_id) {
                    // Compatibility with older direct-product orders.
                    $productId = (int) $item->product_id;

                    $requiredStock[$productId] =
                        ($requiredStock[$productId] ?? 0) + (int) $item->quantity;
                } else {
                    // Old basket orders without a snapshot cannot be restored safely.
                    throw ValidationException::withMessages([
                        'order' => 'تعذر استرجاع مخزون هذا الطلب القديم. يرجى مراجعة الإدارة.',
                    ]);
                }
            }

            $products = Product::whereIn('id', array_keys($requiredStock))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requiredStock as $productId => $quantity) {
                if (!$products->has($productId)) {
                    throw ValidationException::withMessages([
                        'order' => 'تعذر استرجاع أحد المنتجات المحذوفة من الطلب.',
                    ]);
                }

                $products[$productId]->increment('stock', $quantity);
            }

            $order->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'تم إلغاء الطلب واسترجاع المخزون بنجاح.');
    }
}
