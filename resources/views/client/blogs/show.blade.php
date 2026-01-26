@extends('layouts.client')

@section('title', $blog->title)

@section('content')

<style>
    /* ===== BLOG CONTENT ===== */

    .blog-content h1 {
        font-size: 2.25rem;
        font-weight: 800;
        margin: 2.5rem 0 1.25rem;
    }

    .blog-content h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 2.25rem 0 1rem;
        color: #ec4899;
        border-left: 4px solid #ec4899;
        padding-left: 12px;
    }

    .blog-content h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 1.75rem 0 0.75rem;
    }

    .blog-content p {
        margin-bottom: 1rem;
        line-height: 1.75;
        color: #4b5563;
    }

    .blog-content ul {
        list-style: disc;
        padding-left: 1.75rem;
        margin-bottom: 1.25rem;
    }

    .blog-content li {
        margin-bottom: 0.5rem;
    }

    /* ===== ẢNH TRONG CONTENT – TỐI ƯU TUYỆT ĐỐI ===== */
    .blog-content img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 2rem auto;
        object-fit: contain;        /* không cắt ảnh */
        border-radius: 16px;
        background-color: #fff;
    }

    /* Nếu ảnh quá cao (infographic dài) */
    .blog-content img {
        max-height: 80vh;
    }

    /* Mobile */
    @media (max-width: 640px) {
        .blog-content img {
            max-height: 60vh;
            margin: 1.25rem auto;
        }
    }
</style>

<div class="max-w-4xl mx-auto py-16 px-4">

    {{-- TIÊU ĐỀ --}}
    <h1 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">
        {{ $blog->title }}
    </h1>

    {{-- ẢNH ĐẠI DIỆN (KHÔNG BỊ HỤT) --}}
    @if($blog->image_url)
        <img
            src="{{ $blog->image_url }}"
            alt="{{ $blog->title }}"
            style="
                width:100%;
                height:auto;
                max-height:70vh;
                object-fit:contain;
            "
            class="rounded-2xl mb-10 shadow bg-white"
        >
    @endif

    {{-- NỘI DUNG --}}
    <div class="blog-content">
        {!! $blog->content !!}
    </div>

</div>
@endsection
