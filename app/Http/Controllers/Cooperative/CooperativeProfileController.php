<?php

namespace App\Http\Controllers\Cooperative;

use App\Http\Controllers\Controller;
use App\Models\Cooperative;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CooperativeProfileController extends Controller
{
    /**
     * Get the cooperative belonging to the authenticated user.
     */
    private function getCooperative(): Cooperative
    {
        return Cooperative::where('user_id', Auth::id())->firstOrFail();
    }

    /**
     * Display the cooperative profile editing page.
     */
    public function edit(): View
    {
        $cooperative = $this->getCooperative();

        return view('cooperative.profile.edit', compact('cooperative'));
    }

    /**
     * Update the cooperative profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $cooperative = $this->getCooperative();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'village' => ['required', 'string', 'max:255'],
            'story' => ['required', 'string', 'min:30', 'max:5000'],
            'founded_year' => [
                'required',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],
            'members_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'women_led' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldLogo = $cooperative->logo;
        $oldCover = $cooperative->cover_photo;

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('cooperatives/logos', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            $validated['cover_photo'] = $request->file('cover_photo')
                ->store('cooperatives/covers', 'public');
        }

        // A missing checkbox means false.
        $validated['women_led'] = $request->boolean('women_led');

        // Never allow a cooperative to change its featured status.
        unset($validated['is_featured']);

        $cooperative->update($validated);

        // Delete previous images only after the new profile is saved.
        if ($request->hasFile('logo') && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        if ($request->hasFile('cover_photo') && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()
            ->route('cooperative.profile.edit')
            ->with('success', 'Your cooperative profile has been updated successfully.');
    }
}
