<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Truongcosmetics - Nguyễn Danh Trường')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AlpineJS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- FIX nháy Alpine -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-gray-100 font-sans">

<!-- ================= HEADER ================= -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div
                class="w-11 h-11 rounded-full
                       bg-gradient-to-br from-pink-500 to-purple-600
                       flex items-center justify-center
                       text-white text-xl font-extrabold
                       shadow-lg
                       group-hover:scale-110 transition">
                NDT
            </div>

            <div class="leading-tight">
                <div class="text-2xl font-extrabold tracking-wide text-pink-600">
                    Truong<span class="text-gray-800">cosmetics</span>
                </div>
                <div class="text-xs text-gray-500">
                    Mỹ phẩm chính hãng
                </div>
            </div>
        </a>

        <!-- MENU -->
        <nav class="hidden md:flex items-center gap-8 font-medium">

            <a href="{{ route('home') }}"
               class="relative pb-1 group {{ request()->routeIs('home') ? 'text-pink-600 font-semibold' : 'text-gray-700 hover:text-pink-600' }}">
                Trang chủ
                <span class="absolute left-0 -bottom-1 h-[2px] bg-pink-600 transition-all
                    {{ request()->routeIs('home') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>

            <a href="{{ route('shop') }}"
               class="relative pb-1 group {{ request()->routeIs('shop*') ? 'text-pink-600 font-semibold' : 'text-gray-700 hover:text-pink-600' }}">
                Sản phẩm
                <span class="absolute left-0 -bottom-1 h-[2px] bg-pink-600 transition-all
                    {{ request()->routeIs('shop*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>

            @auth
            <a href="{{ route('orders.index') }}"
               class="relative pb-1 group {{ request()->routeIs('orders*') ? 'text-pink-600 font-semibold' : 'text-gray-700 hover:text-pink-600' }}">
                Đơn hàng
                <span class="absolute left-0 -bottom-1 h-[2px] bg-pink-600 transition-all
                    {{ request()->routeIs('orders*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>
            @endauth

            <a href="{{ route('blogs') }}"
               class="relative pb-1 group {{ request()->routeIs('blogs*') ? 'text-pink-600 font-semibold' : 'text-gray-700 hover:text-pink-600' }}">
                Blog
                <span class="absolute left-0 -bottom-1 h-[2px] bg-pink-600 transition-all
                    {{ request()->routeIs('blogs*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>

            <a href="{{ route('about') }}"
               class="relative pb-1 group {{ request()->routeIs('about') ? 'text-pink-600 font-semibold' : 'text-gray-700 hover:text-pink-600' }}">
                Giới thiệu
                <span class="absolute left-0 -bottom-1 h-[2px] bg-pink-600 transition-all
                    {{ request()->routeIs('about') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>

            <a href="{{ route('contact') }}"
               class="relative pb-1 group {{ request()->routeIs('contact') ? 'text-pink-600 font-semibold' : 'text-gray-700 hover:text-pink-600' }}">
                Liên hệ
                <span class="absolute left-0 -bottom-1 h-[2px] bg-pink-600 transition-all
                    {{ request()->routeIs('contact') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>
        </nav>

        <!-- ACTIONS -->
        <div class="flex items-center gap-6">

            @guest
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-pink-600">Đăng nhập</a>
                <a href="{{ route('register') }}"
                   class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700">
                    Đăng ký
                </a>
            @endguest

            @auth
                <!-- CART -->
                <a href="{{ route('cart.index') }}"
                   class="relative text-2xl text-gray-700 hover:text-pink-600">
                    <i class="fas fa-shopping-cart"></i>
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="absolute -top-3 -right-3 bg-red-500 text-white text-xs
                                     w-6 h-6 rounded-full flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- PROFILE -->
                <a href="{{ route('profile.index') }}" class="text-gray-700 hover:text-pink-600">
                    <i class="fas fa-user-circle text-3xl"></i>
                </a>

                <!-- ADMIN -->
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800">
                        Quản trị
                    </a>
                @endif

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-red-600 hover:text-red-700 font-medium">
                        Đăng xuất
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>

<!-- ================= MAIN ================= -->
<main class="min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4">
        @yield('content')
    </div>
</main>

<!-- ================= FOOTER ================= -->
<footer class="bg-[#2f3e34] text-gray-200 mt-20">
    <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-4 gap-10">

        <div>
            <h3 class="text-lg font-bold mb-4">Thông tin chung</h3>
            <p class="mb-2">📍 18A Lê Trọng Tấn, Hà Đông</p>
            <p class="mb-2">📞 0797475264</p>
            <p class="mb-4">✉️ truong626215@gmail.com</p>
        </div>

        <div>
            <h3 class="text-lg font-bold mb-4">Về chúng tôi</h3>
            <ul class="space-y-2">
                <li><a href="{{ route('page.show','gioi-thieu') }}" class="hover:text-yellow-400">Giới thiệu</a></li>
                <li><a href="{{ route('page.show','chinh-sach') }}" class="hover:text-yellow-400">Chính sách</a></li>
                <li><a href="{{ route('blogs') }}" class="hover:text-yellow-400">Tin tức</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-yellow-400">Liên hệ</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-lg font-bold mb-4">Giờ làm việc</h3>
            <p>Thứ 2 – 6: 08:00 – 20:00</p>
            <p>Thứ 7: 08:00 – 23:00</p>
            <p class="text-red-400 font-semibold">Chủ nhật: Đóng cửa</p>
        </div>

        <div>
            <h3 class="text-lg font-bold mb-4">Liên hệ</h3>
            <form action="{{ route('contact.store') }}" method="POST" class="flex">
                @csrf
                <input type="email" name="email" required
                       class="w-full px-4 py-2 bg-gray-800 text-white rounded-l"
                       placeholder="Email của bạn">
                <button class="px-4 py-2 bg-yellow-400 text-black rounded-r font-semibold">
                    Gửi
                </button>
            </form>
        </div>
    </div>

    <div class="border-t border-gray-600 py-6 text-center text-sm">
        © {{ date('Y') }} Truongcosmetics – Đồ án tốt nghiệp<br>
        Nguyễn Danh Trường – 2210900071 – K22CNT4
    </div>
</footer>

{{-- 🔥 CHO SCRIPT CỦA VIEW --}}
@stack('scripts')

</body>
</html>
