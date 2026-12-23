<?php

namespace App\Http\Controllers;

use App\Models\Cooperative;
use Illuminate\View\View;

class CooperativeController extends Controller
{
    // Display approved cooperatives
    public function index(): View
    {
        $cooperatives = Cooperative::whereHas('user', function ($query) {
            $query->where('is_approved', true);
        })
            ->with(['user'])
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_active', true);
                }
            ])
            ->latest()
            ->get();

        return view('cooperatives.index', compact('cooperatives'));
    }

    // Display one cooperative
    public function show(Cooperative $cooperative): View
    {
        abort_unless(
            $cooperative->user()
                ->where('is_approved', true)
                ->exists(),
            404
        );

        $cooperative->load([
            'user',
            'products' => function ($query) {
                $query->where('is_active', true)
                    ->latest();
            },
            'baskets' => function ($query) {
                $query->where('is_active', true);
            }
        ]);

        return view('cooperatives.show', compact('cooperative'));
    }
}

