<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * =========================
     * 1. XEM HỒ SƠ CÁ NHÂN
     * =========================
     */
    public function index()
    {
        return view('client.profile.index');
    }

    /**
     * =========================
     * 2. FORM SỬA HỒ SƠ
     * =========================
     */
    public function edit()
    {
        return view('client.profile.edit');
    }

    /**
     * =========================
     * 3. CẬP NHẬT HỒ SƠ + AVATAR
     * =========================
     */
    public function update(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'avatar'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Dữ liệu cập nhật cơ bản
        $data = [
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ];

        /**
         * =========================
         * UPLOAD AVATAR (NẾU CÓ)
         * =========================
         */
        if ($request->hasFile('avatar')) {

            // Xóa avatar cũ (nếu tồn tại)
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Lưu avatar mới
            $data['avatar'] = $request
                ->file('avatar')
                ->store('avatars', 'public');
        }

        // Cập nhật user
        $user->update($data);

        return redirect()
            ->route('profile.index')
            ->with('success', 'Cập nhật hồ sơ thành công');
    }

    /**
     * =========================
     * 4. FORM ĐỔI MẬT KHẨU
     * =========================
     */
    public function passwordForm()
    {
        return view('client.profile.password');
    }

    /**
     * =========================
     * 5. XỬ LÝ ĐỔI MẬT KHẨU
     * =========================
     */
    public function updatePassword(Request $request)
    {
        // Validate
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không đúng',
            ]);
        }

        // Cập nhật mật khẩu mới
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // (Khuyến nghị) Logout sau khi đổi mật khẩu
        Auth::logout();

        return redirect()
            ->route('login')
            ->with('success', 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.');
    }
}
