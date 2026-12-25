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

            $products = Product::where('cooperative_id', $cooperative->id);

            $orders = Order::where('cooperative_id', $cooperative->id)
                ->with(['user', 'items'])
                ->latest()
                ->take(5)
                ->get();

            $ordersCount = Order::where('cooperative_id', $cooperative->id)
                ->count();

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

        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {

            // Current month boundaries.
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

            // Delivered sales across the platform.
            $sales = Order::where('status', 'delivered')
                ->sum('subtotal');

            // Platform commission: 10% of delivered sales.
            $commission = $sales * 0.10;


            /*
            |--------------------------------------------------------------------------
            | MONTHLY STATISTICS
            |--------------------------------------------------------------------------
            */

            $monthlySales = Order::where('status', 'delivered')
                ->where('created_at', '>=', $monthStart)
                ->where('created_at', '<', $nextMonthStart)
                ->sum('subtotal');

            $monthlyCommission = $monthlySales * 0.10;

            $monthlyOrdersCount = Order::where('created_at', '>=', $monthStart)
                ->where('created_at', '<', $nextMonthStart)
                ->count();


            /*
            |--------------------------------------------------------------------------
            | ORDER STATUS STATISTICS
            |--------------------------------------------------------------------------
            */

            $pendingOrdersCount = Order::where('status', 'pending')
                ->count();

            $deliveredOrdersCount = Order::where('status', 'delivered')
                ->count();


            /*
            |--------------------------------------------------------------------------
            | GIFT ORDERS
            |--------------------------------------------------------------------------
            */

            $giftOrdersCount = Order::where('is_gift', true)
                ->count();

            $giftOrdersPercentage = $ordersCount > 0
                ? ($giftOrdersCount / $ordersCount) * 100
                : 0;


            /*
            |--------------------------------------------------------------------------
            | RECENT ORDERS
            |--------------------------------------------------------------------------
            */

            $orders = Order::with(['user', 'cooperative'])
                ->latest()
                ->take(5)
                ->get();


            /*
            |--------------------------------------------------------------------------
            | TOP-SELLING PRODUCTS
            |--------------------------------------------------------------------------
            |
            | A normal order item contains one product.
            | A basket order item contains several products.
            |
            | We first use stock_snapshot when it contains the products
            | and quantities saved at checkout.
            |
            | If no snapshot is available, we use the basket's products
            | and their pivot quantities as a fallback.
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
                 * Case 1: Use the saved stock snapshot.
                 */
                if (!empty($snapshot)) {

                    foreach ($snapshot as $productId => $quantity) {

                        // Support snapshots stored as a list of arrays.
                        if (is_array($quantity)) {

                            $snapshotProductId = $quantity['product_id']
                                ?? $quantity['id']
                                ?? null;

                            $snapshotQuantity = $quantity['quantity'] ?? 0;

                        } else {

                            // Support snapshots stored as product_id => quantity.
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

                        if ($snapshotProductId <= 0 || $snapshotQuantity <= 0) {
                            continue;
                        }

                        $soldQuantities[$snapshotProductId] =
                            ($soldQuantities[$snapshotProductId] ?? 0)
                            + $snapshotQuantity;
                    }

                    continue;
                }


                /*
                 * Case 2: Normal product order item.
                 */
                if ($item->product_id) {

                    $productId = (int) $item->product_id;

                    $soldQuantities[$productId] =
                        ($soldQuantities[$productId] ?? 0)
                        + (int) $item->quantity;

                    continue;
                }


                /*
                 * Case 3: Basket order item without a snapshot.
                 *
                 * The quantity of each product in the basket is multiplied
                 * by the number of baskets ordered.
                 */
                if ($item->basket_id && $item->basket) {

                    foreach ($item->basket->products as $product) {

                        $productId = (int) $product->id;

                        $quantityInsideBasket =
                            (int) $product->pivot->quantity;

                        $totalProductQuantity =
                            $quantityInsideBasket * (int) $item->quantity;

                        $soldQuantities[$productId] =
                            ($soldQuantities[$productId] ?? 0)
                            + $totalProductQuantity;
                    }
                }
            }


            /*
             * Sort products by units sold.
             */
            arsort($soldQuantities);


            /*
             * IMPORTANT:
             * Define $topProductIds BEFORE using it in whereIn().
             */
            $topProductIds = array_slice(
                array_keys($soldQuantities),
                0,
                5
            );


            /*
             * Retrieve the top five products.
             */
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
                    DB::raw('SUM(orders.subtotal) as delivered_sales')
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
