<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Hiển thị form đăng nhập
     */
    public function show()
    {
        // Nếu đã đăng nhập rồi thì chuyển về trang chủ
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập
     */
   public function login(Request $request)
{
    // Validate
    $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    $remember = $request->has('remember');

    // TÌM USER THỦ CÔNG
    $user = \App\Models\User::where('email', $request->email)->first();

    // KIỂM TRA MẬT KHẨU TRỰC TIẾP (KHÔNG HASH)
    if ($user && $user->password === $request->password) {
        // ĐĂNG NHẬP THỦ CÔNG
        Auth::login($user, $remember);

        $request->session()->regenerate();

        // Chuyển hướng theo role
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    // Sai email hoặc mật khẩu
    return back()->withErrors([
        'email' => 'Email hoặc mật khẩu không đúng.',
    ])->withInput($request->only('email'));
}
}