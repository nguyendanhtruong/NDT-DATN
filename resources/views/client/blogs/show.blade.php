@extends('layouts.client')

@section('title',$blog->title)

@section('content')
<div class="max-w-4xl mx-auto py-16 px-4">

<h1 class="text-4xl font-bold mb-6">
    {{ $blog->title }}
</h1>

<img src="{{ $blog->image_url }}"
     class="w-full h-96 object-cover rounded mb-6">

<div class="text-gray-700 leading-relaxed">
    {!! $blog->content !!}
</div>

</div>
@endsection
