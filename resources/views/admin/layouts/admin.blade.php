<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin - BeautyShop')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .menu-active {
            background-color: #fdf2f8;
            color: #db2777;
            font-weight: 700;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-white shadow-xl flex flex-col">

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
            Truong<span class="text-gray-800">cosmetics</span>
        </div>
        <div class="text-xs text-gray-500">
            Mỹ phẩm chính hãng
        </div>
    </div>
</a>

        <!-- MENU -->
        <nav class="flex-1 px-4 py-6 space-y-1 text-sm text-gray-700 overflow-y-auto">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-pink-50 transition
               {{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-chart-pie w-4"></i>
                Dashboard
            </a>

            <!-- SẢN PHẨM -->
            <div class="mt-6 text-gray-400 uppercase text-xs px-2">Sản phẩm</div>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.products.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-box w-4"></i>
                Sản phẩm
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.categories.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-list w-4"></i>
                Danh mục
            </a>

            <a href="{{ route('admin.brands.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.brands.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-tags w-4"></i>
                Thương hiệu
            </a>

            <a href="{{ route('admin.reviews.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.reviews.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-star w-4"></i>
                Đánh giá
            </a>

            <!-- BÁN HÀNG -->
            <div class="mt-6 text-gray-400 uppercase text-xs px-2">Bán hàng</div>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.orders.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-receipt w-4"></i>
                Đơn hàng
            </a>

            <a href="{{ route('admin.invoices.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.invoices.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar w-4"></i>
                Hóa đơn
            </a>
            <a href="{{ route('admin.shippings.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.shippings.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-truck w-4"></i>
                Vận đơn
            </a>
            <!-- KHO -->
            <div class="mt-6 text-gray-400 uppercase text-xs px-2">Kho & Nhập</div>

            <a href="{{ route('admin.suppliers.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100">
                <i class="fa-solid fa-truck-field w-4"></i>
                Nhà cung cấp
            </a>

            <a href="{{ route('admin.purchase-orders.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100">
                <i class="fa-solid fa-warehouse w-4"></i>
                Phiếu nhập
            </a>
           <!-- QUẢN LÝ TỒN KHO -->
            <a href="{{ route('admin.stock.index') }}"
            class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
            {{ request()->routeIs('admin.stock.index') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-boxes-stacked w-4"></i>
                Quản lý tồn kho
            </a>
           <!-- LỊCH SỬ KHO TOÀN HỆ THỐNG -->
            <a href="{{ route('admin.stock.history_all') }}"
            class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
            {{ request()->routeIs('admin.stock.history_all') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left w-4"></i>
                Lịch sử kho
            </a>
            <!-- BÁO CÁO KHO -->
            <a href="{{ route('admin.stock.report') }}"
            class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
            {{ request()->routeIs('admin.stock.report') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-chart-column w-4"></i>
                Báo cáo kho
            </a>
                        <!-- NỘI DUNG -->
            <div class="mt-6 text-gray-400 uppercase text-xs px-2">Nội dung</div>

            <a href="{{ route('admin.blogs.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100">
                <i class="fa-solid fa-newspaper w-4"></i>
                Blog
            </a>

            <a href="{{ route('admin.sliders.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100">
                <i class="fa-solid fa-images w-4"></i>
                Slider
            </a>
            
            <a href="{{ route('admin.pages.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.pages.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-file-lines w-4"></i>
                Trang tĩnh
            </a>

            <a href="{{ route('admin.contacts.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100
               {{ request()->routeIs('admin.contacts.*') ? 'menu-active' : '' }}">
                <i class="fa-solid fa-envelope w-4"></i>
                Liên hệ
            </a>

            <!-- HỆ THỐNG -->
            <div class="mt-6 text-gray-400 uppercase text-xs px-2">Hệ thống</div>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100">
                <i class="fa-solid fa-users w-4"></i>
                Người dùng
            </a>

        </nav>

        <!-- FOOTER SIDEBAR -->
        <div class="p-4 border-t text-sm space-y-3">

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-pink-200 flex items-center justify-center font-bold text-pink-700">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
                <div>
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">Admin</p>
                </div>
            </div>

            <a href="{{ route('home') }}"
               class="flex items-center gap-2 text-gray-600 hover:text-pink-600 transition">
                <i class="fa-solid fa-house"></i>
                Về trang chủ website
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="flex items-center gap-2 text-red-600 hover:text-red-700">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Đăng xuất
                </button>
            </form>

        </div>

    </aside>

    <!-- ================= CONTENT ================= -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>

</div>

</body>
</html>
