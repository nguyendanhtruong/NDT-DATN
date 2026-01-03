@extends('layouts.client')

@section('title','Blog làm đẹp')

@section('content')
<div class="max-w-7xl mx-auto py-16 px-4">

<h1 class="text-5xl font-extrabold text-center mb-14">
    Blog làm đẹp
</h1>

<div class="grid md:grid-cols-3 gap-10">
@foreach($blogs as $blog)
    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <a href="{{ route('blog.show',$blog->slug) }}">
            <img src="{{ $blog->image_url }}"
                 class="h-56 w-full object-cover">
        </a>

        <div class="p-6">
            <h3 class="font-bold text-xl mb-2">
                {{ $blog->title }}
            </h3>
            <p class="text-gray-600">
                {{ $blog->short_description }}
            </p>
            <a href="{{ route('blog.show',$blog->slug) }}"
               class="inline-block mt-4 text-pink-600 font-semibold">
                Đọc tiếp →
            </a>
        </div>
    </div>
@endforeach
</div>

<div class="mt-12 flex justify-center">
    {{ $blogs->links() }}
</div>

</div>
@endsection
