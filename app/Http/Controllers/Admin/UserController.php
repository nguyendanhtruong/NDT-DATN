<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    // DANH SÁCH USER
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // XEM CHI TIẾT USER
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    // ❌ KHÔNG LÀM CREATE / EDIT / DELETE
}
