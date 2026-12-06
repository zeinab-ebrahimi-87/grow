<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // نمایش صفحه ورود
    public function showLogin()
    {
        return view('auth.login');
    }

    // پردازش فرم ورود
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());
        if (RateLimiter::tooManyAttempts('login:' . $throttleKey, 5)) {
            return back()->withErrors([
                'email' => 'تعداد تلاش‌های ورود بیش از حد مجاز است. لطفاً کمی بعد دوباره تلاش کنید.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->has('remember'))) {
            RateLimiter::clear('login:' . $throttleKey);
            $request->session()->regenerate();
            
            // بررسی ادمین بودن
            if (auth()->user()->is_admin) {
                return redirect()->intended('/admin');
            }
            
            return redirect()->intended('/dashboard');
        }

        RateLimiter::hit('login:' . $throttleKey, 60);

        return back()->withErrors([
            'email' => 'ایمیل یا رمز عبور اشتباه است.',
        ])->onlyInput('email');
    }

    // نمایش صفحه ثبت‌نام
    public function showRegister()
    {
        return view('auth.register');
    }

    // پردازش فرم ثبت‌نام
    public function register(Request $request)
    {
        $registrationKey = 'register:' . $request->ip();
        if (RateLimiter::tooManyAttempts($registrationKey, 5)) {
            return back()->withErrors([
                'email' => 'تعداد درخواست‌های ثبت‌نام بیش از حد مجاز است. لطفاً کمی بعد دوباره تلاش کنید.',
            ])->onlyInput('email');
        }
        RateLimiter::hit($registrationKey, 3600);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'این ایمیل قبلاً در سیستم ثبت‌نام کرده است. لطفاً وارد شوید یا رمز خود را بازیابی کنید.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'حساب کاربری شما با موفقیت ساخته شد!');
    }

    // خروج از حساب
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}