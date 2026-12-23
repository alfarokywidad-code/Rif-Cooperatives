<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use Illuminate\View\View;

class BasketController extends Controller
{
    // Display available gift baskets
    public function index(): View
    {
        $baskets = Basket::where('is_active', true)
            ->whereHas('cooperative.user', function ($query) {
                $query->where('is_approved', true);
            })
            ->with(['cooperative', 'products'])
            ->latest()
            ->get();

        return view('baskets.index', compact('baskets'));
    }
}

