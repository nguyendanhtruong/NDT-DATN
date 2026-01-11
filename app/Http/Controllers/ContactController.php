<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Form liên hệ
    public function index()
    {
        return view('client.contact.index');
    }

    // Gửi liên hệ
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'nullable|max:100',
            'email'   => 'required|email',
            'phone'   => 'nullable|max:20',
            'subject' => 'nullable|max:255',
            'message' => 'required',
        ]);

        Contact::create($request->all());

        return back()->with('success', 'Gửi liên hệ thành công! Chúng tôi sẽ phản hồi sớm.');
    }
}
