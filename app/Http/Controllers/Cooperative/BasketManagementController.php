<?php

namespace App\Http\Controllers\Cooperative;

use App\Http\Controllers\Controller;
use App\Models\Basket;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BasketManagementController extends Controller
{
    private function cooperative()
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless($cooperative, 403);

        return $cooperative;
    }

    public function index(): View
    {
        $cooperative = $this->cooperative();

        $baskets = $cooperative->baskets()
            ->with('products')
            ->latest()
            ->get();

        return view('cooperative.baskets.index', compact('baskets'));
    }

    public function create(): View
    {
        $cooperative = $this->cooperative();

        $products = $cooperative->products()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('cooperative.baskets.form', [
            'basket' => new Basket(),
            'products' => $products,
            'selectedProducts' => [],
            'pageTitle' => 'Create Gift Basket',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cooperative = $this->cooperative();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'image' => ['nullable', 'image', 'max:3072'],
            'products' => ['required', 'array', 'min:1'],
            'products.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1'],
        ]);

        $productIds = array_map('intval', $validated['products']);

        $ownedProducts = $cooperative->products()
            ->whereIn('id', $productIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($ownedProducts) !== count($productIds)) {
            return back()
                ->withInput()
                ->withErrors(['products' => 'You can only add your own products to a basket.']);
        }

        $syncData = [];

        foreach ($productIds as $productId) {
            $quantity = $validated['quantities'][$productId] ?? null;

            if (!is_numeric($quantity) || (int) $quantity < 1) {
                return back()
                    ->withInput()
                    ->withErrors(['quantities' => 'Please enter a valid quantity for every selected product.']);
            }

            $syncData[$productId] = [
                'quantity' => (int) $quantity,
            ];
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('baskets', 'public')
            : null;

        try {
            DB::transaction(function () use ($cooperative, $validated, $syncData, $imagePath) {
                $basket = $cooperative->baskets()->create([
                    'name' => $validated['name'],
                    'description' => $validated['description'],
                    'price' => $validated['price'],
                    'image' => $imagePath,
                    'is_active' => request()->boolean('is_active'),
                ]);

                $basket->products()->sync($syncData);
            });
        } catch (\Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('cooperative.baskets.index')
            ->with('success', 'Gift basket created successfully.');
    }

    public function edit(Basket $basket): View
    {
        $cooperative = $this->cooperative();

        abort_unless(
            $basket->cooperative_id === $cooperative->id,
            404
        );

        $products = $cooperative->products()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $basket->load('products');

        $selectedProducts = $basket->products
            ->mapWithKeys(fn ($product) => [
                $product->id => $product->pivot->quantity,
            ])
            ->all();

        return view('cooperative.baskets.form', [
            'basket' => $basket,
            'products' => $products,
            'selectedProducts' => $selectedProducts,
            'pageTitle' => 'Edit Gift Basket',
        ]);
    }

    public function update(Request $request, Basket $basket): RedirectResponse
    {
        $cooperative = $this->cooperative();

        abort_unless(
            $basket->cooperative_id === $cooperative->id,
            404
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'image' => ['nullable', 'image', 'max:3072'],
            'products' => ['required', 'array', 'min:1'],
            'products.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1'],
        ]);

        $productIds = array_map('intval', $validated['products']);

        $ownedProducts = $cooperative->products()
            ->whereIn('id', $productIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($ownedProducts) !== count($productIds)) {
            return back()
                ->withInput()
                ->withErrors(['products' => 'You can only add your own products to a basket.']);
        }

        $syncData = [];

        foreach ($productIds as $productId) {
            $quantity = $validated['quantities'][$productId] ?? null;

            if (!is_numeric($quantity) || (int) $quantity < 1) {
                return back()
                    ->withInput()
                    ->withErrors(['quantities' => 'Please enter a valid quantity for every selected product.']);
            }

            $syncData[$productId] = [
                'quantity' => (int) $quantity,
            ];
        }

        $oldImage = $basket->image;
        $imagePath = $oldImage;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('baskets', 'public');
        }

        try {
            DB::transaction(function () use ($basket, $validated, $syncData, $imagePath, $request) {
                $basket->update([
                    'name' => $validated['name'],
                    'description' => $validated['description'],
                    'price' => $validated['price'],
                    'image' => $imagePath,
                    'is_active' => $request->boolean('is_active'),
                ]);

                $basket->products()->sync($syncData);
            });
        } catch (\Throwable $exception) {
            if ($request->hasFile('image') && $imagePath !== $oldImage) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('cooperative.baskets.index')
            ->with('success', 'Gift basket updated successfully.');
    }

    public function destroy(Basket $basket): RedirectResponse
    {
        $cooperative = $this->cooperative();

        abort_unless(
            $basket->cooperative_id === $cooperative->id,
            404
        );

        $basket->products()->detach();

        $image = $basket->image;

        $basket->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('cooperative.baskets.index')
            ->with('success', 'Gift basket deleted successfully.');
    }
}
