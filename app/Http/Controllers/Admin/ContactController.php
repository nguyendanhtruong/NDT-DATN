<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    /**
     * Danh sách liên hệ
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(15);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Xem chi tiết liên hệ
     * Tự động chuyển trạng thái new → read
     */
    public function show(Contact $contact)
    {
        if ($contact->status === 'new') {
            $contact->update([
                'status' => 'read'
            ]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    /**
     * Xóa liên hệ
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Đã xóa liên hệ thành công');
    }
}
