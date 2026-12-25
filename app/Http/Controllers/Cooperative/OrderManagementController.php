<?php

namespace App\Http\Controllers\Cooperative;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderManagementController extends Controller
{
    /**
     * Display orders belonging to the authenticated cooperative.
     */
    public function index(): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless($cooperative, 403);

        $orders = Order::where('cooperative_id', $cooperative->id)
            ->with(['user', 'items'])
            ->latest()
            ->paginate(10);

        return view('cooperative.orders.index', compact('orders'));
    }

    /**
     * Display one order.
     */
    public function show(Order $order): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative &&
            (int) $order->cooperative_id === (int) $cooperative->id,
            403
        );

        $order->load([
            'user',
            'shippingZone',
            'items.product',
            'items.basket',
        ]);

        return view('cooperative.orders.show', compact('order'));
    }

    /**
     * Move an order to its next allowed status.
     */
    public function updateStatus(Order $order): RedirectResponse
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative &&
            (int) $order->cooperative_id === (int) $cooperative->id,
            403
        );

        DB::transaction(function () use ($order) {
            // Lock the order before changing its status.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $nextStatuses = [
                'pending' => 'confirmed',
                'confirmed' => 'preparing',
                'preparing' => 'shipped',
                'shipped' => 'delivered',
            ];

            $nextStatus = $nextStatuses[$lockedOrder->status] ?? null;

            if (!$nextStatus) {
                throw ValidationException::withMessages([
                    'status' => 'This order cannot be moved to another status.',
                ]);
            }

            $data = [
                'status' => $nextStatus,
            ];

            // Save the delivery date when the order is delivered.
            if ($nextStatus === 'delivered') {
                $data['delivered_at'] = now();
            }

            $lockedOrder->update($data);
        });

        return redirect()
            ->route('cooperative.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }
}