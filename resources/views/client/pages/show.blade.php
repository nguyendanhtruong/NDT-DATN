@extends('layouts.client')

@section('title', $page->title)

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

    <h1 class="text-3xl font-extrabold text-pink-600 mb-6">
        {{ $page->title }}
    </h1>

    {{-- ẢNH GIỚI THIỆU --}}
    @if($page->image)
        <img src="{{ asset('storage/'.$page->image) }}"
             alt="{{ $page->title }}"
             class="w-full rounded-lg mb-6">
    @endif

    {{-- NỘI DUNG --}}
    <div class="prose max-w-none">
        {!! $page->content !!}
    </div>

</div>

@endsection
