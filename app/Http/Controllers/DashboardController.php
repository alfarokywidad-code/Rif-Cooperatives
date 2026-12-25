<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use App\Models\Cooperative;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Display the dashboard according to the authenticated user's role.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER DASHBOARD
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | COOPERATIVE DASHBOARD
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'cooperative') {
            $cooperative = $user->cooperative;

            if (!$cooperative) {
                return redirect()->route('cooperative.setup');
            }

            if (!$user->is_approved) {
                return redirect()->route('pending');
            }

            $products = Product::where(
                'cooperative_id',
                $cooperative->id
            );

            $orders = Order::where(
                'cooperative_id',
                $cooperative->id
            )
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

            $sales = Order::where(
                'cooperative_id',
                $cooperative->id
            )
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

        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {

            $monthStart = now()->startOfMonth();
            $nextMonthStart = now()->addMonth()->startOfMonth();

            /*
            |--------------------------------------------------------------------------
            | GENERAL STATISTICS
            |--------------------------------------------------------------------------
            */

            $ordersCount = Order::count();

            $cooperativesCount = Cooperative::count();

            $pendingCooperativesCount = Cooperative::whereHas(
                'user',
                function ($query) {
                    $query->where('is_approved', false);
                }
            )->count();

            $productsCount = Product::count();

            // Total sales from delivered orders only.
            $sales = (float) Order::where('status', 'delivered')
                ->sum('subtotal');

            // Platform commission: 10% of delivered subtotal.
            $commission = round($sales * 0.10, 2);

            /*
            |--------------------------------------------------------------------------
            | MONTHLY STATISTICS
            |--------------------------------------------------------------------------
            */

            // Use delivered_at because commission is earned after delivery.
            $monthlySales = (float) Order::where('status', 'delivered')
                ->whereNotNull('delivered_at')
                ->where('delivered_at', '>=', $monthStart)
                ->where('delivered_at', '<', $nextMonthStart)
                ->sum('subtotal');

            $monthlyCommission = round($monthlySales * 0.10, 2);

            // Orders are counted by their creation date.
            $monthlyOrdersCount = Order::where(
                'created_at',
                '>=',
                $monthStart
            )
                ->where('created_at', '<', $nextMonthStart)
                ->count();

            /*
            |--------------------------------------------------------------------------
            | ORDER STATUS STATISTICS
            |--------------------------------------------------------------------------
            */

            $pendingOrdersCount = Order::where(
                'status',
                'pending'
            )->count();

            $deliveredOrdersCount = Order::where(
                'status',
                'delivered'
            )->count();

            /*
            |--------------------------------------------------------------------------
            | GIFT ORDERS
            |--------------------------------------------------------------------------
            */

            $giftOrdersCount = Order::where(
                'is_gift',
                true
            )->count();

            $giftOrdersPercentage = $ordersCount > 0
                ? ($giftOrdersCount / $ordersCount) * 100
                : 0;

            /*
            |--------------------------------------------------------------------------
            | RECENT ORDERS
            |--------------------------------------------------------------------------
            */

            $orders = Order::with([
                'user',
                'cooperative',
            ])
                ->latest()
                ->take(5)
                ->get();

            /*
            |--------------------------------------------------------------------------
            | TOP-SELLING PRODUCTS
            |--------------------------------------------------------------------------
            |
            | Product orders are counted directly.
            | Basket orders use stock_snapshot when available.
            | Older basket orders fall back to their basket products.
            |
            */

            $soldQuantities = [];

            $deliveredOrderItems = OrderItem::whereHas(
                'order',
                function ($query) {
                    $query->where('status', 'delivered');
                }
            )
                ->with('basket.products')
                ->get([
                    'id',
                    'product_id',
                    'basket_id',
                    'quantity',
                    'stock_snapshot',
                ]);

            foreach ($deliveredOrderItems as $item) {

                $snapshot = $item->stock_snapshot ?? [];

                /*
                 * Case 1: Saved stock snapshot.
                 */
                if (is_array($snapshot) && !empty($snapshot)) {

                    foreach ($snapshot as $productId => $quantity) {

                        if (is_array($quantity)) {
                            // List format:
                            // [
                            //   ['product_id' => 1, 'quantity' => 2]
                            // ]

                            $snapshotProductId = $quantity['product_id']
                                ?? $quantity['id']
                                ?? null;

                            $snapshotQuantity = $quantity['quantity']
                                ?? 0;
                        } else {
                            // Map format:
                            // [product_id => quantity]

                            $snapshotProductId = $productId;
                            $snapshotQuantity = $quantity;
                        }

                        if (
                            !is_numeric($snapshotProductId) ||
                            !is_numeric($snapshotQuantity)
                        ) {
                            continue;
                        }

                        $snapshotProductId = (int) $snapshotProductId;
                        $snapshotQuantity = (int) $snapshotQuantity;

                        if (
                            $snapshotProductId <= 0 ||
                            $snapshotQuantity <= 0
                        ) {
                            continue;
                        }

                        $soldQuantities[$snapshotProductId] =
                            ($soldQuantities[$snapshotProductId] ?? 0)
                            + $snapshotQuantity;
                    }

                    continue;
                }

                /*
                 * Case 2: Normal product order.
                 */
                if ($item->product_id) {

                    $productId = (int) $item->product_id;

                    $soldQuantities[$productId] =
                        ($soldQuantities[$productId] ?? 0)
                        + (int) $item->quantity;

                    continue;
                }

                /*
                 * Case 3: Basket order without a snapshot.
                 */
                if ($item->basket_id && $item->basket) {

                    foreach ($item->basket->products as $product) {

                        $productId = (int) $product->id;

                        $quantityInsideBasket = (int) (
                            $product->pivot->quantity
                        );

                        $totalProductQuantity =
                            $quantityInsideBasket
                            * (int) $item->quantity;

                        $soldQuantities[$productId] =
                            ($soldQuantities[$productId] ?? 0)
                            + $totalProductQuantity;
                    }
                }
            }

            // Sort products by units sold, descending.
            arsort($soldQuantities);

            // Keep only the five best-selling product IDs.
            $topProductIds = array_slice(
                array_keys($soldQuantities),
                0,
                5
            );

            // Retrieve products and preserve their ranking.
            $topProducts = Product::whereIn('id', $topProductIds)
                ->get()
                ->sortBy(function ($product) use ($topProductIds) {
                    return array_search(
                        $product->id,
                        $topProductIds
                    );
                })
                ->values()
                ->map(function ($product) use ($soldQuantities) {

                    $product->units_sold =
                        $soldQuantities[$product->id] ?? 0;

                    return $product;
                });

            /*
            |--------------------------------------------------------------------------
            | TOP COOPERATIVES
            |--------------------------------------------------------------------------
            */

            $topCooperatives = DB::table('cooperatives')
                ->join(
                    'orders',
                    'cooperatives.id',
                    '=',
                    'orders.cooperative_id'
                )
                ->where('orders.status', 'delivered')
                ->select(
                    'cooperatives.id',
                    'cooperatives.name',
                    DB::raw(
                        'SUM(orders.subtotal) as delivered_sales'
                    )
                )
                ->groupBy(
                    'cooperatives.id',
                    'cooperatives.name'
                )
                ->orderByDesc('delivered_sales')
                ->take(5)
                ->get();

            /*
            |--------------------------------------------------------------------------
            | TOP PROMO CODES
            |--------------------------------------------------------------------------
            */

            $topPromoCodes = PromoCode::orderByDesc('used_count')
                ->take(5)
                ->get();

            /*
            |--------------------------------------------------------------------------
            | RETURN ADMIN DASHBOARD
            |--------------------------------------------------------------------------
            */

            return view('admin.dashboard', compact(
                'orders',
                'ordersCount',
                'cooperativesCount',
                'pendingCooperativesCount',
                'productsCount',
                'sales',
                'commission',
                'monthlySales',
                'monthlyCommission',
                'monthlyOrdersCount',
                'pendingOrdersCount',
                'deliveredOrdersCount',
                'giftOrdersCount',
                'giftOrdersPercentage',
                'topProducts',
                'topCooperatives',
                'topPromoCodes'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | UNAUTHORIZED ROLE
        |--------------------------------------------------------------------------
        */

        abort(403);
    }
}
