<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Hiển thị trang tài khoản user
     */
    public function index()
    {
        return view('client.account.index', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Không cho user tạo tài khoản ở đây
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Không dùng
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Xem chi tiết user (chỉ chính mình)
     */
    public function show(User $user)
    {
        if ($user->id !== Auth::id()) {
            abort(403);
        }

        return view('client.account.show', compact('user'));
    }

    /**
     * Form sửa tài khoản (chính mình)
     */
    public function edit(User $user)
    {
        if ($user->id !== Auth::id()) {
            abort(403);
        }

        return view('client.account.edit', compact('user'));
    }

    /**
     * Cập nhật thông tin user
     */
    public function update(Request $request, User $user)
    {
        if ($user->id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name'    => 'required|max:100',
            'phone'   => 'nullable|max:20',
            'address' => 'nullable|max:255',
        ]);

        $user->update([
            'name'    => $request->input('name'),
            'phone'   => $request->input('phone'),
            'address' => $request->input('address'),
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công');
    }

    /**
     * User không được xoá tài khoản
     */
    public function destroy(User $user)
    {
        abort(403);
    }
}
