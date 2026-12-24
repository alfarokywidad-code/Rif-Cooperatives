<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cooperative;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CooperativeApprovalController extends Controller
{
    // Display cooperatives waiting for approval
    public function index(): View
    {
        $cooperatives = Cooperative::with('user')
            ->whereHas('user', function ($query) {
                $query->where('is_approved', false);
            })
            ->latest()
            ->get();

        return view('admin.cooperatives.index', compact('cooperatives'));
    }

    // Approve a cooperative
    public function approve(Cooperative $cooperative): RedirectResponse
    {
        $cooperative->user()->update([
            'is_approved' => true,
        ]);

        return redirect()
            ->route('admin.cooperatives.index')
            ->with('success', 'Cooperative approved successfully.');
    }
}

