@extends('layouts.client')

@section('title','Liên hệ')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow">

<h1 class="text-3xl font-bold mb-6">Liên hệ</h1>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-4 mb-4 rounded">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
@csrf

<input name="name" placeholder="Họ tên" class="w-full border p-3 rounded">
<input name="email" placeholder="Email*" class="w-full border p-3 rounded">
<input name="phone" placeholder="Số điện thoại" class="w-full border p-3 rounded">
<input name="subject" placeholder="Tiêu đề" class="w-full border p-3 rounded">
<textarea name="message" placeholder="Nội dung*" class="w-full border p-3 rounded"></textarea>

<button class="bg-pink-600 text-white px-6 py-3 rounded">
    Gửi liên hệ
</button>
</form>

</div>
@endsection
