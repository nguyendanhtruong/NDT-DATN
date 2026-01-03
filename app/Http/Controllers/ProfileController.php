<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // =========================
    // XEM HỒ SƠ
    // =========================
    public function index()
    {
        return view('client.profile.index');
    }

    // =========================
    // CẬP NHẬT THÔNG TIN
    // =========================
    public function update(Request $request)
    {
        $request->validate([
            'name'    => 'required|max:100',
            'phone'   => 'nullable|max:20',
            'address' => 'nullable|max:255',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công');
    }

    // =========================
    // ĐỔI MẬT KHẨU
    // =========================
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không đúng'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công');
    }
}
