<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    // Display the shopping cart page
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('cart.index', compact('cart', 'subtotal'));
    }

    // Check whether the cart contains items from another cooperative
    private function hasDifferentCooperative(array $cart, int $cooperativeId): bool
    {
        foreach ($cart as $item) {
            if ((int) $item['cooperative_id'] !== $cooperativeId) {
                return true;
            }
        }

        return false;
    }

    // Add a product to the cart
    public function addProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product->load('cooperative.user');

        abort_unless(
            $product->is_active &&
                $product->cooperative &&
                $product->cooperative->user &&
                $product->cooperative->user->is_approved,
            404
        );

        $cart = $request->session()->get('cart', []);
        $cooperativeId = (int) $product->cooperative_id;

        if ($this->hasDifferentCooperative($cart, $cooperativeId)) {
            return back()->withErrors([
                'cart' => 'Your cart contains items from another cooperative. Please complete your current order or empty your cart before shopping from a different cooperative.',
            ])->with('open_cart', true);
        }

        $key = 'product-' . $product->id;

        $currentQuantity = $cart[$key]['quantity'] ?? 0;
        $newQuantity = $currentQuantity + $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'cart' => 'The requested quantity exceeds the available stock.',
            ]);
        }

        $cart[$key] = [
            'type' => 'product',
            'id' => $product->id,
            'cooperative_id' => $cooperativeId,
            'name' => $product->name,
            'price' => (float) $product->price,
            'image' => $product->image,
            'quantity' => $newQuantity,
        ];

        $request->session()->put('cart', $cart);

        return back()
            ->with('success', 'Product added to your cart.')
            ->with('open_cart', true);
    }

    // Add a gift basket to the cart
    public function addBasket(Request $request, Basket $basket): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $basket->load(['cooperative.user', 'products']);

        abort_unless(
            $basket->is_active &&
                $basket->cooperative &&
                $basket->cooperative->user &&
                $basket->cooperative->user->is_approved,
            404
        );

        if ($basket->products->isEmpty()) {
            return back()->withErrors([
                'cart' => 'This gift basket has no products yet.',
            ]);
        }

        $validProducts = $basket->products->every(function ($product) use ($basket) {
            return $product->is_active
                && (int) $product->cooperative_id === (int) $basket->cooperative_id
                && $product->pivot->quantity > 0;
        });

        if (! $validProducts) {
            return back()->withErrors([
                'cart' => 'This gift basket is not currently available.',
            ]);
        }

        // Calculate the available number of gift baskets
        $availableQuantity = $basket->products->map(function ($product) {
            return intdiv(
                $product->stock,
                $product->pivot->quantity
            );
        })->min();

        $cart = $request->session()->get('cart', []);
        $cooperativeId = (int) $basket->cooperative_id;

        if ($this->hasDifferentCooperative($cart, $cooperativeId)) {
            return back()->withErrors([
                'cart' => 'Your cart already contains items from another cooperative.',
            ]);
        }

        $key = 'basket-' . $basket->id;

        $currentQuantity = $cart[$key]['quantity'] ?? 0;
        $newQuantity = $currentQuantity + $validated['quantity'];

        if ($newQuantity > $availableQuantity) {
            return back()->withErrors([
                'cart' => 'The requested number of gift baskets is not available.',
            ]);
        }

        $cart[$key] = [
            'type' => 'basket',
            'id' => $basket->id,
            'cooperative_id' => $cooperativeId,
            'name' => $basket->name,
            'price' => (float) $basket->price,
            'image' => $basket->image,
            'quantity' => $newQuantity,
        ];

        $request->session()->put('cart', $cart);

        return back()
            ->with('success', 'Gift basket added to your cart.')
            ->with('open_cart', true);
    }

    // Update the quantity of a cart item
    public function update(Request $request, string $key): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);

        if (! isset($cart[$key])) {
            return back()->withErrors([
                'cart' => 'This item was not found in your cart.',
            ]);
        }

        $item = $cart[$key];
        $quantity = $validated['quantity'];

        if ($item['type'] === 'product') {
            $product = Product::with('cooperative.user')
                ->findOrFail($item['id']);

            abort_unless(
                $product->is_active &&
                    $product->cooperative &&
                    $product->cooperative->user &&
                    $product->cooperative->user->is_approved,
                404
            );

            if ($quantity > $product->stock) {
                return back()->withErrors([
                    'cart' => 'The requested quantity exceeds the available stock.',
                ]);
            }

            $cart[$key]['price'] = (float) $product->price;
        } elseif ($item['type'] === 'basket') {
            $basket = Basket::with(['cooperative.user', 'products'])
                ->findOrFail($item['id']);

            abort_unless(
                $basket->is_active &&
                    $basket->cooperative &&
                    $basket->cooperative->user &&
                    $basket->cooperative->user->is_approved,
                404
            );

            if ($basket->products->isEmpty()) {
                return back()->withErrors([
                    'cart' => 'This gift basket is not available.',
                ]);
            }

            $availableQuantity = $basket->products->map(function ($product) use ($basket) {
                if (
                    ! $product->is_active ||
                    (int) $product->cooperative_id !== (int) $basket->cooperative_id ||
                    $product->pivot->quantity < 1
                ) {
                    return 0;
                }

                return intdiv(
                    $product->stock,
                    $product->pivot->quantity
                );
            })->min();

            if ($quantity > $availableQuantity) {
                return back()->withErrors([
                    'cart' => 'The requested number of gift baskets is not available.',
                ]);
            }

            $cart[$key]['price'] = (float) $basket->price;
        } else {
            return back()->withErrors([
                'cart' => 'Invalid cart item.',
            ]);
        }

        $cart[$key]['quantity'] = $quantity;

        $request->session()->put('cart', $cart);

        return back()
            ->with('success', 'Cart updated successfully.')
            ->with('open_cart', true);
    }

    // Remove one item from the cart
    public function remove(Request $request, string $key): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (! isset($cart[$key])) {
            return back()->withErrors([
                'cart' => 'This item was not found in your cart.',
            ]);
        }

        unset($cart[$key]);

        $request->session()->put('cart', $cart);

        return back()
            ->with('success', 'Item removed from your cart.')
            ->with('open_cart', true);
    }

    // Empty the entire cart
    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()
            ->with('success', 'Your cart is now empty.')
            ->with('open_cart', true);
    }
}
