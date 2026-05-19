<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLogin()
    {
        // إذا كان مسجل دخول بالفعل، حوله للوحة التحكم
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // معالجة محاولة تسجيل الدخول
    public function login(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // محاولة تسجيل الدخول
        $credentials = $request->only('username', 'password');
        
        if (Auth::attempt($credentials)) {
            // إذا نجح الدخول
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // إذا فشل الدخول
        return back()->withErrors([
            'username' => 'اسم المستخدم أو كلمة السر غير صحيحة',
        ])->onlyInput('username');
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}