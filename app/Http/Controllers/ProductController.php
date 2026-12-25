<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display active products from approved cooperatives.
     */
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->whereHas('cooperative.user', function ($query) {
                $query->where('is_approved', true);
            })
            ->with([
                'cooperative',
                'category',
                'labels',
            ])
            ->latest()
            ->paginate(12);

        return view('products.index', compact('products'));
    }

    /**
     * Display one product.
     */
    public function show(Product $product): View
    {
        $isAvailable = $product->is_active
            && $product->cooperative
            && $product->cooperative->user
            && $product->cooperative->user->is_approved;

        abort_unless($isAvailable, 404);

        $product->load([
            'cooperative',
            'category',
            'labels',
        ]);

        return view('products.show', compact('product'));
    }
}