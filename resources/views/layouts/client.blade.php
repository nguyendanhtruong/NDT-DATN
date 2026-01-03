<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BeautyShop - Mỹ phẩm cao cấp')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-3xl font-bold text-pink-600 hover:text-pink-700 transition">
            BeautyShop
        </a>

        <nav class="hidden md:flex items-center gap-8 text-gray-700 font-medium">
            <a href="{{ route('home') }}" class="hover:text-pink-600 transition">Trang chủ</a>
            <a href="{{ route('shop') }}" class="hover:text-pink-600 transition">Sản phẩm</a>
            <a href="{{ route('orders.index') }}" class="hover:text-pink-600 transition">Đơn hàng</a>
            <a href="{{ route('blogs') }}" class="hover:text-pink-600 transition">Blog</a>
        </nav>

        <div class="flex items-center gap-6">
            @guest
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-pink-600">Đăng nhập</a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700 transition">Đăng ký</a>
            @endguest

            @auth
                <!-- GIỎ HÀNG REALTIME -->
                <a href="{{ route('cart') }}" class="relative text-2xl text-gray-700 hover:text-pink-600 transition">
                    <i class="fas fa-shopping-cart"></i>
                    @php $currentCount = session('cartCount', 0); @endphp
                    @if($currentCount > 0)
                        <span class="absolute -top-3 -right-3 bg-red-500 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center animate-pulse">
                            {{ $currentCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('profile') }}" class="text-gray-700 hover:text-pink-600 transition">
                    <i class="fas fa-user-circle text-3xl"></i>
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800 transition font-medium">
                        Quản trị
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium transition">
                        Đăng xuất
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>

<main class="min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4">
        @yield('content')
    </div>
</main>

<footer class="bg-gray-900 text-white text-center py-8 mt-16">
    <div class="max-w-7xl mx-auto px-4">
        <p class="text-2xl font-bold mb-4">BeautyShop</p>
        <p class="text-sm text-gray-400">
            © {{ date('Y') }} BeautyShop - Đồ án tốt nghiệp<br>
            Nguyễn Danh Trường - 2210900071 - K22CNT4
        </p>
    </div>
</footer>
</body>
</html>