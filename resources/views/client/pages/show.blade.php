@extends('layouts.client')

@section('title', $page->title)

@section('content')

<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-6">

        {{-- ================= BREADCRUMB ================= --}}
        <nav class="text-sm text-gray-500 mb-6">
            Trang chủ / Giới thiệu /
            <span class="text-gray-900 font-semibold">
                {{ $page->title }}
            </span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 bg-white p-8 rounded-2xl shadow">

            {{-- ================= BÊN TRÁI – HÌNH ẢNH ================= --}}
            <div>

                {{-- KHUNG ẢNH CHÍNH --}}
                <div class="relative rounded-2xl overflow-hidden border">

                   {{-- LOGO KIỂU LANDING PAGE --}}
                        <div class="absolute top-6 left-6 z-30
                                    bg-yellow-300
                                    w-40 h-40
                                    rounded-2xl
                                    shadow-2xl
                                    flex flex-col items-center justify-center
                                    text-center">

                            {{-- CHỮ CÁI CHÍNH --}}
                            <span class="text-7xl font-extrabold text-green-900 leading-none">
                                NDT
                            </span>

                            {{-- SLOGAN --}}
                            <span class="mt-2 text-sm font-medium text-green-800 tracking-wide">
                                Truongcosmetics
                            </span>

                            <span class="text-xs text-green-700">
                                Đẹp từ sự an tâm
                            </span>
                        </div>


                    {{-- ẢNH CHÍNH --}}
                    <img id="mainImage"
                         src="{{ $page->image
                                ? asset('storage/'.$page->image)
                                : asset('images/default.jpg') }}"
                         class="w-full h-[420px] object-cover transition-all duration-300">

                    {{-- NÚT TRÁI --}}
                    <button onclick="prevImage()"
                            class="absolute left-3 top-1/2 -translate-y-1/2
                                   bg-white w-10 h-10 rounded-full
                                   shadow flex items-center justify-center
                                   hover:bg-gray-100">
                        ‹
                    </button>

                    {{-- NÚT PHẢI --}}
                    <button onclick="nextImage()"
                            class="absolute right-3 top-1/2 -translate-y-1/2
                                   bg-white w-10 h-10 rounded-full
                                   shadow flex items-center justify-center
                                   hover:bg-gray-100">
                        ›
                    </button>
                </div>

                {{-- THUMBNAIL --}}
                <div id="thumbs"
                     class="flex gap-3 mt-4 overflow-x-auto">
                    {{-- JS render --}}
                </div>
            </div>

            {{-- ================= BÊN PHẢI – NỘI DUNG ================= --}}
            <div>

                {{-- NHÃN --}}
                <div class="flex items-center gap-3 mb-3">
                    <span class="text-pink-600 font-semibold tracking-widest uppercase text-sm">
                        Về Truongcosmetics
                    </span>
                    <span class="w-12 h-[2px] bg-pink-600"></span>
                </div>

                {{-- TIÊU ĐỀ --}}
                <h1 class="text-3xl xl:text-4xl font-extrabold mb-4">
                    {{ $page->title }}
                </h1>

                {{-- MÔ TẢ NGẮN --}}
                <p class="text-gray-500 mb-6">
                    Mỹ phẩm chính hãng – An toàn – Hiệu quả – Phù hợp làn da người Việt
                </p>

                {{-- THÔNG TIN NHANH (GIỐNG INFO SẢN PHẨM) --}}
                <div class="grid grid-cols-2 gap-4 text-sm mb-8">
                    <div><strong>Danh mục:</strong> Mỹ phẩm</div>
                    <div><strong>Đối tác:</strong> The Ordinary, LRP, YSL</div>
                    <div><strong>Cam kết:</strong> 100% chính hãng</div>
                    <div><strong>Giao hàng:</strong> Toàn quốc</div>
                </div>

                {{-- NỘI DUNG CHÍNH --}}
                <div id="pageContent"
                     class="prose max-w-none text-gray-700">
                    {!! $page->content !!}
                </div>

                {{-- CAM KẾT --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10">
                    <div class="flex gap-3">
                        <span class="text-yellow-400 text-xl">✔</span>
                        <div>
                            <h4 class="font-bold">Mỹ phẩm chính hãng</h4>
                            <p class="text-sm text-gray-600">
                                Nguồn gốc rõ ràng, đầy đủ tem nhãn.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="text-yellow-400 text-xl">✔</span>
                        <div>
                            <h4 class="font-bold">Giao hàng nhanh</h4>
                            <p class="text-sm text-gray-600">
                                Đóng gói cẩn thận, giao toàn quốc.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <a href="{{ route('shop') }}"
                   class="inline-flex items-center justify-center
                          mt-10 px-12 py-4
                          bg-pink-600 hover:bg-pink-700
                          text-white font-semibold rounded-xl
                          transition shadow">
                    Khám phá sản phẩm
                </a>

            </div>
        </div>
    </div>
</section>

{{-- ================= JS GALLERY ================= --}}
<script>
let images = [];
let index = 0;

document.addEventListener('DOMContentLoaded', () => {
    const content = document.getElementById('pageContent');
    const thumbs = document.getElementById('thumbs');
    const mainImage = document.getElementById('mainImage');

    // ảnh banner
    images.push(mainImage.src);

    // ảnh phụ từ content
    content.querySelectorAll('img').forEach(img => {
        img.classList.add('hidden');
        images.push(img.src);
    });

    images.forEach((src, i) => {
        const t = document.createElement('img');
        t.src = src;
        t.className =
            'w-20 h-20 object-cover rounded-lg border cursor-pointer ' +
            'hover:border-pink-500 transition';

        t.onclick = () => {
            index = i;
            mainImage.src = src;
        };

        thumbs.appendChild(t);
    });
});

function nextImage() {
    index = (index + 1) % images.length;
    document.getElementById('mainImage').src = images[index];
}

function prevImage() {
    index = (index - 1 + images.length) % images.length;
    document.getElementById('mainImage').src = images[index];
}
</script>

@endsection
