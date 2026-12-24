<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCooperativeIsApproved
{
    /**
     * Prevent unapproved cooperatives from accessing protected pages.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'cooperative') {
            abort(403, 'Only cooperative accounts can access this page.');
        }

        if (! $user->is_approved) {
            return redirect()->route('pending');
        }

        return $next($request);
    }
}

