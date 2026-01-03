<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Hiển thị form đăng ký
     */
    public function show()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Xử lý đăng ký tài khoản mới - KHÔNG HASH MẬT KHẨU
     */
    public function register(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'address'  => ['nullable', 'string', 'max:255'],
        ], [
            'name.required'      => 'Vui lòng nhập họ tên.',
            'email.required'     => 'Vui lòng nhập email.',
            'email.email'        => 'Email không đúng định dạng.',
            'email.unique'       => 'Email này đã được sử dụng.',
            'password.required'  => 'Vui lòng nhập mật khẩu.',
            'password.min'       => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        // Tạo user mới - LƯU MẬT KHẨU DẠNG TEXT THUẦN (KHÔNG HASH)
      $user = User::create([
    'name'     => trim($request->name),
    'email'    => $request->email,
    'password' => $request->password, // LƯU TRỰC TIẾP, KHÔNG HASH
    'phone'    => $request->phone,
    'address'  => $request->address,
    'role'     => 'user',
]);

        // Tự động đăng nhập sau khi đăng ký
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Chào mừng bạn đến với BeautyStore! Đăng ký thành công 🎉');
    }
}