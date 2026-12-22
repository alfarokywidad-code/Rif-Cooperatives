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
    // عرض صفحة التسجيل
    public function create(): View
    {
        return view('auth.register');
    }

    // معالجة التسجيل
    public function store(Request $request): RedirectResponse
    {
        // التحقق من البيانات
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

            // السماح فقط بإنشاء حساب عميل أو تعاونية
            'role' => ['required', 'in:customer,cooperative'],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        // إنشاء الحساب
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],

            // العميل يُفعّل مباشرة، والتعاونية تنتظر موافقة المسؤول
            'is_approved' => $validated['role'] === 'customer',

            // كلمة المرور تُشفّر عبر hashed cast في User model
            'password' => $validated['password'],
        ]);

        // إطلاق حدث التسجيل
        event(new Registered($user));

        // تسجيل دخول المستخدم
        Auth::login($user);

        // توجيه التعاونية إلى صفحة الانتظار
        if ($user->role === 'cooperative') {
            return redirect()->route('pending');
        }
        // توجيه العميل إلى لوحة التحكم
        return redirect()->route('dashboard');
    }
}

