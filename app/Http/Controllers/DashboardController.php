<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Cooperative;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Customer Dashboard
        if ($user->role === 'customer') {

            $orders = Order::where('user_id', $user->id)
                ->with(['cooperative', 'items'])
                ->latest()
                ->take(5)
                ->get();

            $ordersCount = Order::where('user_id', $user->id)->count();

            return view('dashboard', compact(
                'orders',
                'ordersCount'
            ));
        }

        // Cooperative Dashboard
        if ($user->role === 'cooperative') {

            $cooperative = $user->cooperative;

            // Complete cooperative profile first
            if (! $cooperative) {
                return redirect()->route('cooperative.setup');
            }

            // Only approved cooperatives can access dashboard
            if (! $user->is_approved) {
                return redirect()->route('pending');
            }

            $products = Product::where(
                'cooperative_id',
                $cooperative->id
            );

            $orders = Order::where('cooperative_id', $cooperative->id)
                ->with(['user', 'items'])
                ->latest()
                ->take(5)
                ->get();

            $ordersCount = Order::where(
                'cooperative_id',
                $cooperative->id
            )->count();

            $productsCount = (clone $products)->count();

            $lowStockCount = (clone $products)
                ->where('stock', '<', 5)
                ->count();

            $sales = Order::where('cooperative_id', $cooperative->id)
                ->where('status', 'delivered')
                ->sum('subtotal');

            return view('cooperative.dashboard', compact(
                'cooperative',
                'orders',
                'ordersCount',
                'productsCount',
                'lowStockCount',
                'sales'
            ));
        }

        // Admin Dashboard
        if ($user->role === 'admin') {

            $orders = Order::with(['user', 'cooperative'])
                ->latest()
                ->take(5)
                ->get();

            $ordersCount = Order::count();

            $cooperativesCount = Cooperative::count();

            $pendingCooperativesCount = Cooperative::whereHas(
                'user',
                function ($query) {
                    $query->where('is_approved', false);
                }
            )->count();

            $productsCount = Product::count();

            $sales = Order::where('status', 'delivered')
                ->sum('subtotal');

            $commission = $sales * 0.10;

            return view('admin.dashboard', compact(
                'orders',
                'ordersCount',
                'cooperativesCount',
                'pendingCooperativesCount',
                'productsCount',
                'sales',
                'commission'
            ));
        }

        abort(403);
    }
}
