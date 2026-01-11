@extends('admin.layouts.admin')

@section('title','Thêm slider')

@section('content')
<h1 class="text-2xl font-bold mb-6">➕ Thêm Slider</h1>

@include('admin.sliders._form', [
    'action' => route('admin.sliders.store'),
    'method' => 'POST',
    'slider' => null
])
@endsection
