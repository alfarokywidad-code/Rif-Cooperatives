<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use App\Models\Cooperative;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\ShippingZone;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Get fresh cart details from the database.
     */
    private function getCartDetails(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return ['error' => 'Your cart is empty.'];
        }

        $lines = [];
        $subtotal = 0;
        $cooperativeId = null;

        foreach ($cart as $key => $item) {

            if (! isset($item['type'], $item['id'], $item['quantity'])) {
                return ['error' => 'Your cart contains an invalid item.'];
            }

            $quantity = filter_var(
                $item['quantity'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($quantity === false) {
                return ['error' => 'Your cart contains an invalid quantity.'];
            }

            if ($item['type'] === 'product') {

                $product = Product::with('cooperative.user')
                    ->find($item['id']);

                if (
                    ! $product ||
                    ! $product->is_active ||
                    ! $product->cooperative ||
                    ! $product->cooperative->user ||
                    ! $product->cooperative->user->is_approved
                ) {
                    return ['error' => 'A product in your cart is no longer available.'];
                }

                $line = [
                    'key' => $key,
                    'type' => 'product',
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->image,
                    'price' => (float) $product->price,
                    'quantity' => $quantity,
                    'available_quantity' => (int) $product->stock,
                ];

                $currentCooperativeId = (int) $product->cooperative_id;

            } elseif ($item['type'] === 'basket') {

                $basket = Basket::with([
                    'cooperative.user',
                    'products',
                ])->find($item['id']);

                if (
                    ! $basket ||
                    ! $basket->is_active ||
                    ! $basket->cooperative ||
                    ! $basket->cooperative->user ||
                    ! $basket->cooperative->user->is_approved
                ) {
                    return ['error' => 'A gift basket in your cart is no longer available.'];
                }

                if ($basket->products->isEmpty()) {
                    return ['error' => 'A gift basket in your cart has no products.'];
                }

                $availableQuantity = $basket->products
                    ->map(function ($product) use ($basket) {

                        if (
                            ! $product->is_active ||
                            (int) $product->cooperative_id !== (int) $basket->cooperative_id ||
                            (int) $product->pivot->quantity < 1
                        ) {
                            return 0;
                        }

                        return intdiv(
                            (int) $product->stock,
                            (int) $product->pivot->quantity
                        );
                    })
                    ->min();

                $line = [
                    'key' => $key,
                    'type' => 'basket',
                    'id' => $basket->id,
                    'name' => $basket->name,
                    'image' => $basket->image,
                    'price' => (float) $basket->price,
                    'quantity' => $quantity,
                    'available_quantity' => (int) $availableQuantity,
                ];

                $currentCooperativeId = (int) $basket->cooperative_id;

            } else {
                return ['error' => 'Your cart contains an invalid item type.'];
            }

            if (
                $cooperativeId !== null &&
                $cooperativeId !== $currentCooperativeId
            ) {
                return [
                    'error' => 'Your cart cannot contain items from different cooperatives.',
                ];
            }

            $cooperativeId = $currentCooperativeId;

            if ($quantity > $line['available_quantity']) {
                return [
                    'error' => 'Some items in your cart no longer have enough stock.',
                ];
            }

            $line['line_total'] = round(
                $line['price'] * $quantity,
                2
            );

            $subtotal += $line['line_total'];

            $lines[] = $line;
        }

        return [
            'lines' => $lines,
            'subtotal' => round($subtotal, 2),
            'cooperative_id' => $cooperativeId,
        ];
    }

    /**
     * Display the checkout page.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $cartData = $this->getCartDetails($request);

        if (isset($cartData['error'])) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => $cartData['error']]);
        }

        $lines = $cartData['lines'];
        $subtotal = $cartData['subtotal'];

        $shippingZones = ShippingZone::where('is_active', true)
            ->orderBy('name')
            ->get();

        $user = $request->user();

        $zoneId = old(
            'shipping_zone_id',
            $user->shipping_zone_id
        );

        $selectedZone = $shippingZones->firstWhere(
            'id',
            (int) $zoneId
        );

        $deliveryFee = 0;

        if ($subtotal < 500 && $selectedZone) {
            $deliveryFee = (float) $selectedZone->delivery_fee;
        }

        $promoCode = null;
        $discount = 0;
        $promoError = null;

        $savedCode = $request->session()->get('promo_code');

        if ($savedCode) {

            $promoCode = PromoCode::whereRaw(
                'UPPER(code) = ?',
                [strtoupper($savedCode)]
            )->first();

            if (
                ! $promoCode ||
                ! $this->isPromoCodeValid($promoCode, $subtotal)
            ) {
                $request->session()->forget('promo_code');

                $promoCode = null;

                $promoError = 'This promo code is no longer valid for your order.';

            } else {

                $discount = $this->calculateDiscount(
                    $promoCode,
                    $subtotal
                );
            }
        }

        $total = round(
            $subtotal - $discount + $deliveryFee,
            2
        );

        return view('checkout.index', compact(
            'lines',
            'subtotal',
            'shippingZones',
            'selectedZone',
            'deliveryFee',
            'promoCode',
            'discount',
            'promoError',
            'total'
        ));
    }

    /**
     * Check whether a promo code is valid.
     */
    private function isPromoCodeValid(
        PromoCode $promoCode,
        float $subtotal
    ): bool {

        if (! $promoCode->is_active) {
            return false;
        }

        if (
            $promoCode->expires_at &&
            $promoCode->expires_at->isPast()
        ) {
            return false;
        }

        if (
            $promoCode->usage_limit !== null &&
            $promoCode->used_count >= $promoCode->usage_limit
        ) {
            return false;
        }

        if ($subtotal < (float) $promoCode->min_total) {
            return false;
        }

        if (
            ! in_array(
                $promoCode->discount_type,
                ['percentage', 'fixed'],
                true
            )
        ) {
            return false;
        }

        if (
            $promoCode->discount_type === 'percentage' &&
            (
                (float) $promoCode->discount_value <= 0 ||
                (float) $promoCode->discount_value > 100
            )
        ) {
            return false;
        }

        if (
            $promoCode->discount_type === 'fixed' &&
            (float) $promoCode->discount_value <= 0
        ) {
            return false;
        }

        return true;
    }

    /**
     * Calculate the discount amount.
     */
    private function calculateDiscount(
        PromoCode $promoCode,
        float $subtotal
    ): float {

        if ($promoCode->discount_type === 'percentage') {

            $discount = $subtotal *
                ((float) $promoCode->discount_value / 100);

        } else {

            $discount = (float) $promoCode->discount_value;
        }

        return round(
            min($discount, $subtotal),
            2
        );
    }

    /**
     * Apply a promo code.
     */
    public function applyPromo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'promo_code' => ['required', 'string', 'max:100'],
        ]);

        $cartData = $this->getCartDetails($request);

        if (isset($cartData['error'])) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => $cartData['error']]);
        }

        $code = strtoupper(trim($validated['promo_code']));

        $promoCode = PromoCode::whereRaw(
            'UPPER(code) = ?',
            [$code]
        )->first();

        if (
            ! $promoCode ||
            ! $this->isPromoCodeValid(
                $promoCode,
                $cartData['subtotal']
            )
        ) {
            return back()->withErrors([
                'promo_code' => 'This promo code is invalid or cannot be used for this order.',
            ]);
        }

        $request->session()->put(
            'promo_code',
            $promoCode->code
        );

        return redirect()
            ->route('checkout.show')
            ->with('success', 'Promo code applied successfully.');
    }

    /**
     * Remove the applied promo code.
     */
    public function removePromo(Request $request): RedirectResponse
    {
        $request->session()->forget('promo_code');

        return redirect()
            ->route('checkout.show')
            ->with('success', 'Promo code removed.');
    }

    /**
     * Place the order and update inventory.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'shipping_zone_id' => [
                'required',
                'integer',
                'exists:shipping_zones,id',
            ],

            'is_gift' => [
                'nullable',
                'boolean',
            ],

            'delivery_address' => [
                'required_unless:is_gift,1',
                'nullable',
                'string',
                'max:2000',
            ],

            'recipient_name' => [
                'required_if:is_gift,1',
                'nullable',
                'string',
                'max:255',
            ],

            'recipient_phone' => [
                'required_if:is_gift,1',
                'nullable',
                'string',
                'max:30',
            ],

            'recipient_address' => [
                'required_if:is_gift,1',
                'nullable',
                'string',
                'max:2000',
            ],

            'gift_message' => [
                'nullable',
                'string',
                'max:200',
            ],
        ]);

        $isGift = (bool) ($validated['is_gift'] ?? false);

        if (! $isGift) {
            $validated['recipient_name'] = null;
            $validated['recipient_phone'] = null;
            $validated['recipient_address'] = null;
            $validated['gift_message'] = null;
        }

        $order = DB::transaction(function () use (
            $request,
            $validated,
            $isGift
        ) {

            /*
             * Get fresh cart information.
             */
            $cartData = $this->getCartDetails($request);

            if (isset($cartData['error'])) {
                throw ValidationException::withMessages([
                    'cart' => $cartData['error'],
                ]);
            }

            $lines = $cartData['lines'];
            $subtotal = (float) $cartData['subtotal'];

            /*
             * Verify cooperative approval.
             */
            $cooperativeIsApproved = Cooperative::where(
                'id',
                $cartData['cooperative_id']
            )
                ->whereHas('user', function ($query) {
                    $query->where('is_approved', true);
                })
                ->exists();

            if (! $cooperativeIsApproved) {
                throw ValidationException::withMessages([
                    'cart' => 'This cooperative is not currently approved.',
                ]);
            }

            /*
             * Verify shipping zone.
             */
            $shippingZone = ShippingZone::where('is_active', true)
                ->lockForUpdate()
                ->find($validated['shipping_zone_id']);

            if (! $shippingZone) {
                throw ValidationException::withMessages([
                    'shipping_zone_id' => 'The selected shipping zone is unavailable.',
                ]);
            }

            $deliveryFee = $subtotal >= 500
                ? 0
                : (float) $shippingZone->delivery_fee;

            /*
             * Calculate required stock for all cart items.
             */
            $requiredStock = [];

            foreach ($lines as $line) {

                if ($line['type'] === 'product') {

                    $productId = (int) $line['id'];

                    $requiredStock[$productId] =
                        ($requiredStock[$productId] ?? 0) +
                        (int) $line['quantity'];

                } else {

                    $basket = Basket::with('products')
                        ->where('is_active', true)
                        ->find($line['id']);

                    if (
                        ! $basket ||
                        $basket->products->isEmpty()
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'A gift basket is no longer available.',
                        ]);
                    }

                    foreach ($basket->products as $product) {

                        if (
                            ! $product->is_active ||
                            (int) $product->cooperative_id !== (int) $basket->cooperative_id ||
                            (int) $product->pivot->quantity < 1
                        ) {
                            throw ValidationException::withMessages([
                                'cart' => 'A product in a gift basket is no longer available.',
                            ]);
                        }

                        $productId = (int) $product->id;

                        $needed = (int) $product->pivot->quantity *
                            (int) $line['quantity'];

                        $requiredStock[$productId] =
                            ($requiredStock[$productId] ?? 0) +
                            $needed;
                    }
                }
            }

            /*
             * Lock all required product rows.
             */
            $products = Product::whereIn(
                'id',
                array_keys($requiredStock)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            /*
             * Check stock, activity and cooperative ownership.
             */
            foreach ($requiredStock as $productId => $needed) {

                $product = $products->get($productId);

                if (
                    ! $product ||
                    ! $product->is_active ||
                    (int) $product->cooperative_id !== (int) $cartData['cooperative_id'] ||
                    (int) $product->stock < $needed
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'There is not enough stock to complete your order.',
                    ]);
                }
            }

            /*
             * Re-check promo code.
             */
            $promoCode = null;
            $discount = 0;

            $savedCode = $request->session()->get('promo_code');

            if ($savedCode) {

                $promoCode = PromoCode::whereRaw(
                    'UPPER(code) = ?',
                    [strtoupper($savedCode)]
                )
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $promoCode ||
                    ! $this->isPromoCodeValid(
                        $promoCode,
                        $subtotal
                    )
                ) {
                    throw ValidationException::withMessages([
                        'promo_code' => 'The promo code is no longer valid.',
                    ]);
                }

                $discount = $this->calculateDiscount(
                    $promoCode,
                    $subtotal
                );
            }

            $total = round(
                $subtotal - $discount + $deliveryFee,
                2
            );

            /*
             * Create order.
             */
            $order = Order::create([

                'reference' => 'TEMP-' . Str::uuid(),

                'user_id' => $request->user()->id,

                'cooperative_id' => $cartData['cooperative_id'],

                'shipping_zone_id' => $shippingZone->id,

                'promo_code_id' => $promoCode?->id,

                'recipient_name' => $isGift
                    ? $validated['recipient_name']
                    : null,

                'recipient_phone' => $isGift
                    ? $validated['recipient_phone']
                    : null,

                'delivery_address' => $isGift
                    ? $validated['recipient_address']
                    : $validated['delivery_address'],

                'is_gift' => $isGift,

                'gift_message' => $isGift
                    ? ($validated['gift_message'] ?? null)
                    : null,

                'subtotal' => $subtotal,

                'discount' => $discount,

                'delivery_fee' => $deliveryFee,

                'total' => $total,

                'status' => 'pending',
            ]);

            /*
             * Generate final order reference.
             */
            $order->update([
                'reference' => 'CMD-' .
                    now()->format('Y') .
                    '-' .
                    str_pad(
                        (string) $order->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
            ]);

            /*
             * Create order items.
             */
            foreach ($lines as $line) {

                if ($line['type'] === 'product') {

                    $product = $products->get(
                        (int) $line['id']
                    );

                    $order->items()->create([

                        'product_id' => $product->id,

                        'basket_id' => null,

                        'item_name' => $product->name,

                        'unit_price' => $product->price,

                        'quantity' => $line['quantity'],
                    ]);

                } else {

                    $basket = Basket::where('is_active', true)
                        ->find($line['id']);

                    if (! $basket) {
                        throw ValidationException::withMessages([
                            'cart' => 'A gift basket is no longer available.',
                        ]);
                    }

                    $order->items()->create([

                        'product_id' => null,

                        'basket_id' => $basket->id,

                        'item_name' => $basket->name,

                        'unit_price' => $basket->price,

                        'quantity' => $line['quantity'],
                    ]);
                }
            }

            /*
             * Deduct stock.
             */
            foreach ($requiredStock as $productId => $needed) {

                $products->get($productId)->decrement(
                    'stock',
                    $needed
                );
            }

            /*
             * Update promo usage.
             */
            if ($promoCode) {
                $promoCode->increment('used_count');
            }

            /*
             * Update customer's phone number.
             */
            $request->user()->update([
                'phone' => $validated['phone'],
            ]);

            return $order;
        }, 3);

        /*
         * Clear cart after successful transaction.
         */
        $request->session()->forget([
            'cart',
            'promo_code',
            'open_cart',
        ]);

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Your order has been placed successfully.');
    }

    /**
     * Display order confirmation page.
     */
    public function success(
        Request $request,
        Order $order
    ): View {

        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403
        );

        $order->load([
            'items',
            'shippingZone',
            'cooperative',
        ]);

        return view(
            'checkout.success',
            compact('order')
        );
    }
}
