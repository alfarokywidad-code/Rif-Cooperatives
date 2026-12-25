<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Label;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class LabelController extends Controller
{
    /**
     * Display all labels.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $labels = Label::query()
            ->withCount('products')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalLabels = Label::count();

        return view('admin.labels.index', compact(
            'labels',
            'search',
            'totalLabels'
        ));
    }

    /**
     * Show the form for creating a label.
     */
    public function create(): View
    {
        return view('admin.labels.create');
    }

    /**
     * Store a new label.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:labels,name'],
        ]);

        Label::create($validated);

        return redirect()
            ->route('admin.labels.index')
            ->with('success', 'Label created successfully.');
    }

    /**
     * Show the form for editing a label.
     */
    public function edit(Label $label): View
    {
        return view('admin.labels.edit', compact('label'));
    }

    /**
     * Update an existing label.
     */
    public function update(Request $request, Label $label): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('labels', 'name')->ignore($label->id),
            ],
        ]);

        $label->update($validated);

        return redirect()
            ->route('admin.labels.index')
            ->with('success', 'Label updated successfully.');
    }

    /**
     * Delete a label only when it is not assigned to products.
     */
    public function destroy(Label $label): RedirectResponse
    {
        if ($label->products()->exists()) {
            return redirect()
                ->route('admin.labels.index')
                ->with('error', 'This label is assigned to products and cannot be deleted.');
        }

        $label->delete();

        return redirect()
            ->route('admin.labels.index')
            ->with('success', 'Label deleted successfully.');
    }
}
