<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // Display the registration page
    public function create(): View
    {
        return view('auth.register');
    }

    // Handle user registration
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => ['required', 'string', 'max:30'],
            'role' => ['required', 'in:customer,cooperative'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'is_approved' => $validated['role'] === 'customer',
            'password' => $validated['password'],
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Cooperatives must complete their profile before approval
        if ($user->role === 'cooperative') {
            return redirect()->route('cooperative.setup');
        }

        return redirect()->route('dashboard');
    }
}
