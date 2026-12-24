<?php

namespace App\Http\Controllers\Cooperative;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderManagementController extends Controller
{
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

    public function show(Order $order): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative && $order->cooperative_id === $cooperative->id,
            403
        );

        $order->load(['user', 'items', 'shippingZone']);

        return view('cooperative.orders.show', compact('order'));
    }

    public function updateStatus(Order $order): RedirectResponse
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative && $order->cooperative_id === $cooperative->id,
            403
        );

        $nextStatuses = [
            'pending' => 'confirmed',
            'confirmed' => 'preparing',
            'preparing' => 'shipped',
            'shipped' => 'delivered',
        ];

        $nextStatus = $nextStatuses[$order->status] ?? null;

        if (!$nextStatus) {
            throw ValidationException::withMessages([
                'status' => 'لا يمكن تحديث حالة هذا الطلب.',
            ]);
        }

        $order->update(['status' => $nextStatus]);

        return redirect()
            ->route('cooperative.orders.show', $order)
            ->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }
}

