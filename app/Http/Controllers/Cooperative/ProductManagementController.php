<?php

namespace App\Http\Controllers\Cooperative;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Label;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductManagementController extends Controller
{
    /**
     * Display products belonging to the authenticated cooperative.
     */
    public function index(): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless($cooperative, 403);

        $products = $cooperative->products()
            ->with(['category', 'labels'])
            ->latest()
            ->get();

        return view('cooperative.products.index', compact('products'));
    }

    /**
     * Show the form for creating a product.
     */
    public function create(): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless($cooperative, 403);

        $categories = Category::orderBy('name')->get();
        $labels = Label::orderBy('name')->get();

        return view('cooperative.products.create', compact(
            'categories',
            'labels'
        ));
    }

    /**
     * Store a new product.
     */
    public function store(Request $request): RedirectResponse
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless($cooperative, 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:3072'],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['exists:labels,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        $product = $cooperative->products()->create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        $product->labels()->sync($validated['labels'] ?? []);

        return redirect()
            ->route('cooperative.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing a product.
     */
    public function edit(Product $product): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative && $product->cooperative_id === $cooperative->id,
            404
        );

        $categories = Category::orderBy('name')->get();
        $labels = Label::orderBy('name')->get();

        $product->load('labels');

        return view('cooperative.products.edit', compact(
            'product',
            'categories',
            'labels'
        ));
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative && $product->cooperative_id === $cooperative->id,
            404
        );

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:3072'],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['exists:labels,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        $product->labels()->sync($validated['labels'] ?? []);

        return redirect()
            ->route('cooperative.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative && $product->cooperative_id === $cooperative->id,
            404
        );

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('cooperative.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
