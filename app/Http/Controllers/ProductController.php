<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display all active products
     * belonging to approved cooperatives.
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
        abort_unless(
            $product->is_active &&
            $product->cooperative
                ->user()
                ->where('is_approved', true)
                ->exists(),
            404
        );

        $product->load([
            'cooperative',
            'category',
            'labels',
        ]);

        return view('products.show', compact('product'));
    }
}
