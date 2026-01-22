<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // =====================
    // DANH SÁCH USER
    // =====================
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // =====================
    // FORM THÊM USER
    // =====================
    public function create()
    {
        return view('admin.users.create');
    }

    // =====================
    // LƯU USER
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|max:20',
            'address'  => 'nullable|max:255',
            'role'     => 'required|in:user,admin',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password), // nếu đồ án KHÔNG mã hoá → bỏ bcrypt
            'phone'    => $request->phone,
            'address'  => $request->address,
            'role'     => $request->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Thêm tài khoản thành công');
    }

    // =====================
    // XEM CHI TIẾT USER
    // =====================
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    // =====================
    // FORM SỬA USER
    // =====================
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // =====================
    // CẬP NHẬT USER
    // =====================
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'    => 'required|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|max:20',
            'address' => 'nullable|max:255',
            'role'    => 'required|in:user,admin',
        ]);

        // ❗ Không cho tự đổi quyền chính mình
        if (Auth::id() === $user->id && $request->role !== $user->role) {
            return back()->with('error', 'Không thể tự thay đổi quyền của chính mình');
        }

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'role'    => $request->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Cập nhật người dùng thành công');
    }

    // =====================
    // XOÁ USER
    // =====================
    public function destroy(User $user)
    {
        // ❗ Không cho admin tự xoá chính mình
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Không thể xoá tài khoản đang đăng nhập');
        }

        // ❗ Không cho xoá admin khác (an toàn)
        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể xoá tài khoản quản trị');
        }

        $user->delete();

        return back()->with('success', 'Đã xoá người dùng');
    }
}
