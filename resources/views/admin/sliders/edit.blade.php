@extends('admin.layouts.admin')

@section('title','Cập nhật slider')

@section('content')
<h1 class="text-2xl font-bold mb-6">✏️ Cập nhật Slider</h1>

@include('admin.sliders._form', [
    'action' => route('admin.sliders.update',$slider->id),
    'method' => 'PUT',
    'slider' => $slider
])
@endsection
