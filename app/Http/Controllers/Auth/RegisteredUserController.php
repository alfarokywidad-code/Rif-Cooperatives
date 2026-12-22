<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // التحقق من صحة البيانات التي أدخلها المستخدم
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

            // رقم الهاتف إجباري لأنه غير قابل لـ NULL في قاعدة البيانات
            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        // إنشاء حساب العميل
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],

            // الدور يحدد من الخادم وليس من نموذج التسجيل
            'role' => 'customer',

            // العميل العادي لا يحتاج إلى موافقة المسؤول
            'is_approved' => true,

            // Laravel سيقوم بتشفير كلمة المرور بفضل hashed cast
            'password' => $validated['password'],
        ]);

        // إطلاق حدث تسجيل المستخدم
        event(new Registered($user));

        // تسجيل دخول العميل مباشرة بعد إنشاء الحساب
        Auth::login($user);

        // إعادة توجيه العميل إلى لوحة التحكم
        return redirect(route('dashboard', absolute: false));
    }
}

