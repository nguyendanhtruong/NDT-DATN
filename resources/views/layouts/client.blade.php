<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BeautyStore-Nguyễn Danh Trường ')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

<!-- ================= HEADER ================= -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

<!-- LOGO -->
<a href="{{ route('home') }}" class="flex items-center gap-3 group">

    <!-- ICON -->
    <div
        class="w-11 h-11 rounded-full
               bg-gradient-to-br from-pink-500 to-purple-600
               flex items-center justify-center
               text-white text-xl font-extrabold
               shadow-lg
               group-hover:scale-110 transition">
        NDT
    </div>

    <!-- TEXT -->
    <div class="leading-tight">
        <div class="text-2xl font-extrabold tracking-wide text-pink-600">
            Beauty<span class="text-gray-800">Store</span>
        </div>
        <div class="text-xs text-gray-500">
            Mỹ phẩm chính hãng
        </div>
    </div>
</a>

        <!-- MENU -->
<nav class="hidden md:flex items-center gap-8 text-gray-700 font-medium">
    <a href="{{ route('home') }}" class="hover:text-pink-600 transition">
        Trang chủ
    </a>

  
    <a href="{{ route('shop') }}" class="hover:text-pink-600 transition">
        Sản phẩm
    </a>

    @auth
        <a href="{{ route('orders.index') }}" class="hover:text-pink-600 transition">
            Đơn hàng
        </a>
    @endauth

    <a href="{{ route('blogs') }}" class="hover:text-pink-600 transition">
        Blog
    </a>
       <a href="{{ route('about') }}" class="hover:text-pink-600 transition">
        Giới thiệu
    </a>
    <a href="{{ route('contact') }}"
           class="hover:text-pink-600 transition">
    Liên hệ
</a>
</nav>


        <!-- ACTIONS -->
        <div class="flex items-center gap-6">

            {{-- ===== CHƯA ĐĂNG NHẬP ===== --}}
            @guest
                <a href="{{ route('login') }}"
                   class="text-gray-700 hover:text-pink-600 transition">
                    Đăng nhập
                </a>

                <a href="{{ route('register') }}"
                   class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700 transition">
                    Đăng ký
                </a>
            @endguest

            {{-- ===== ĐÃ ĐĂNG NHẬP ===== --}}
            @auth
                <!-- GIỎ HÀNG -->
                <a href="{{ route('cart.index') }}"
                   class="relative text-2xl text-gray-700 hover:text-pink-600 transition">

                    <i class="fas fa-shopping-cart"></i>

                    @if(isset($cartCount) && $cartCount > 0)
                        <span
                            class="absolute -top-3 -right-3
                                   bg-red-500 text-white text-xs font-bold
                                   w-6 h-6 rounded-full
                                   flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- PROFILE -->
                <a href="{{ route('profile.index') }}"
                   class="text-gray-700 hover:text-pink-600 transition"
                   title="Hồ sơ cá nhân">
                    <i class="fas fa-user-circle text-3xl"></i>
                </a>

                <!-- ADMIN -->
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800 transition font-medium">
                        Quản trị
                    </a>
                @endif

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="text-red-600 hover:text-red-700 font-medium transition">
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

        <!-- THÔNG TIN CHUNG -->
        <div>
            <h3 class="text-lg font-bold mb-4">Thông tin chung</h3>

            <p class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-location-dot text-yellow-400"></i>
                18A, Lê Trọng Tấn, Hà Đông
            </p>

            <p class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-phone text-yellow-400"></i>
                0797475264
            </p>

            <p class="flex items-center gap-2 mb-4">
                <i class="fa-solid fa-envelope text-yellow-400"></i>
                truong626215@gmail.com
            </p>

            <div class="flex gap-3">
                <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-yellow-400 text-black">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-yellow-400 text-black">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-yellow-400 text-black">
                    <i class="fab fa-youtube"></i>
                </a>
                <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-yellow-400 text-black">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>

        <!-- VỀ CHÚNG TÔI -->
        <div>
            <h3 class="text-lg font-bold mb-4">Về chúng tôi</h3>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('page.show','gioi-thieu') }}" class="hover:text-yellow-400">
                        › Giới thiệu
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.show','chinh-sach') }}" class="hover:text-yellow-400">
                        › Chính sách
                    </a>
                </li>
                <li>
                    <a href="{{ route('blogs') }}" class="hover:text-yellow-400">
                        › Tin tức
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}" class="hover:text-yellow-400">
                        › Liên hệ
                    </a>
                </li>
            </ul>
        </div>

        <!-- GIỜ LÀM VIỆC -->
        <div>
            <h3 class="text-lg font-bold mb-4">Giờ làm việc</h3>

            <p class="mb-2">
                <strong>Thứ 2 - Thứ 6</strong><br>
                08:00 - 20:00
            </p>

            <p class="mb-2">
                <strong>Thứ 7</strong><br>
                08:00 - 23:00
            </p>

            <p class="font-semibold text-red-400">
                Chủ nhật<br>Đóng cửa
            </p>
        </div>

        <!-- LIÊN HỆ -->
        <div>
            <h3 class="text-lg font-bold mb-4">Liên hệ</h3>

            <p class="mb-4">
                Liên hệ với chúng tôi khi cần!!!
            </p>

            <form action="{{ route('contact.store') }}" method="POST" class="flex">
                @csrf
                <input type="email"
                       name="email"
                       required
                       placeholder="Your email"
                       class="w-full px-4 py-2 rounded-l bg-gray-800 text-white focus:outline-none">

                <button type="submit"
                        class="px-4 py-2 bg-yellow-400 text-black font-semibold rounded-r hover:bg-yellow-500">
                    Gửi đi
                </button>
            </form>
        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="border-t border-gray-600 py-6 text-center text-sm text-gray-400">
        <p class="text-white font-semibold text-lg">BeautyStore-Nguyễn Danh Trường </p>
        <p>
            © {{ date('Y') }} BeautyShop – Đồ án tốt nghiệp <br>
            Nguyễn Danh Trường – 2210900071 – K22CNT4
        </p>
    </div>
</footer>


</body>
</html>
