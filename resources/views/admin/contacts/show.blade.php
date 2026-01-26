@extends('admin.layouts.admin')
@section('title','Chi tiết liên hệ')

@section('content')
<h1 class="text-xl font-bold mb-4">{{ $contact->subject }}</h1>

<p><b>Họ tên:</b> {{ $contact->name }}</p>
<p><b>Email:</b> {{ $contact->email }}</p>
<p><b>Điện thoại:</b> {{ $contact->phone }}</p>

<div class="mt-4 p-4 bg-gray-100 rounded">
    {{ $contact->message }}
</div>

<form method="POST" action="{{ route('admin.contacts.destroy', $contact->id) }}">
    @csrf
    @method('DELETE')

    <button
        onclick="return confirm('Xóa liên hệ này?')"
        class="mt-4 bg-red-600 text-white px-4 py-2 rounded">
        Xóa
    </button>
</form>
@endsection
