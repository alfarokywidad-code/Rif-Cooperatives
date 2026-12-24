<?php

namespace App\Http\Controllers;

use App\Models\Cooperative;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CooperativeSetupController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->cooperative) {
            return redirect()->route('dashboard');
        }

        return view('cooperative.setup');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->cooperative) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'village' => ['required', 'string', 'max:255'],
            'story' => ['required', 'string'],
            'founded_year' => ['nullable', 'integer', 'min:1800', 'max:'.date('Y')],
            'members_count' => ['nullable', 'integer', 'min:1'],
            'women_led' => ['nullable', 'boolean'],
        ]);

        Cooperative::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'village' => $validated['village'],
            'story' => $validated['story'],
            'founded_year' => $validated['founded_year'] ?? null,
            'members_count' => $validated['members_count'] ?? null,
            'women_led' => $request->boolean('women_led'),
            'is_featured' => false,
        ]);

        return redirect()
            ->route('pending')
            ->with('success', 'Your cooperative profile has been submitted for review.');
    }
}

