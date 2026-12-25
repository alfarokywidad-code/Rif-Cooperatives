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
            ->paginate(12);

        return view('cooperative.products.index', compact('products'));
    }

    /**
     * Show the create product form.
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
            'category_id' => [
                'required',
                'exists:categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'image' => [
                'nullable',
                'image',
                'max:3072',
            ],
            'labels' => [
                'nullable',
                'array',
            ],
            'labels.*' => [
                'integer',
                'distinct',
                'exists:labels,id',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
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
     * Show the edit product form.
     */
    public function edit(Product $product): View
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative &&
            (int) $product->cooperative_id === (int) $cooperative->id,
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
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative &&
            (int) $product->cooperative_id === (int) $cooperative->id,
            404
        );

        $validated = $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'image' => [
                'nullable',
                'image',
                'max:3072',
            ],
            'labels' => [
                'nullable',
                'array',
            ],
            'labels.*' => [
                'integer',
                'distinct',
                'exists:labels,id',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $oldImage = $product->image;
        $newImage = $oldImage;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('products', 'public');
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $newImage,
            'is_active' => $request->boolean('is_active'),
        ]);

        $product->labels()->sync($validated['labels'] ?? []);

        // Delete the old image only after the update succeeds.
        if (
            $request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $newImage
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('cooperative.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product only if it has no basket or order history.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $cooperative = Auth::user()->cooperative;

        abort_unless(
            $cooperative &&
            (int) $product->cooperative_id === (int) $cooperative->id,
            404
        );

        // A product used in a gift basket must not be deleted.
        if ($product->baskets()->exists()) {
            return redirect()
                ->route('cooperative.products.index')
                ->with(
                    'error',
                    'This product belongs to a gift basket. Deactivate it instead of deleting it.'
                );
        }

        // Preserve products referenced by previous orders.
        if ($product->orderItems()->exists()) {
            return redirect()
                ->route('cooperative.products.index')
                ->with(
                    'error',
                    'This product has order history and cannot be deleted. You can deactivate it instead.'
                );
        }

        $image = $product->image;

        $product->labels()->detach();
        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('cooperative.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
