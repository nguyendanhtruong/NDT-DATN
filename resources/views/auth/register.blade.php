<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - BeautyStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-100 flex items-center justify-center px-4 py-8">

<div class="w-full max-w-md">
    <!-- Card chính -->
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-pink-500 to-purple-600 py-8 px-10 text-center">
            <h1 class="text-3xl font-bold text-white">BeautyStore-Nguyễn Danh Trường </h1>
            <p class="text-pink-100 mt-2 text-sm">Tạo tài khoản mới của bạn</p>
        </div>

        <!-- Form đăng ký -->
        <div class="p-8 lg:p-10">
            <h2 class="text-2xl font-semibold text-gray-800 text-center mb-8">Đăng ký tài khoản</h2>

            <!-- Thông báo thành công -->
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Hiển thị lỗi validation -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Họ và tên -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                    <input 
                        id="name"
                        name="name" 
                        type="text" 
                        value="{{ old('name') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="Nguyễn Danh Trường">
                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input 
                        id="email"
                        name="email" 
                        type="email" 
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="example@gmail.com">
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mật khẩu -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
                    <input 
                        id="password"
                        name="password" 
                        type="password" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="••••••••">
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Xác nhận mật khẩu -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu</label>
                    <input 
                        id="password_confirmation"
                        name="password_confirmation" 
                        type="password" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="••••••••">
                </div>

                <!-- Số điện thoại (tùy chọn) -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại (tùy chọn)</label>
                    <input 
                        id="phone"
                        name="phone" 
                        type="text" 
                        value="{{ old('phone') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="0797475264">
                    @error('phone')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Địa chỉ (tùy chọn) -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ (tùy chọn)</label>
                    <textarea 
                        id="address"
                        name="address"
                        rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="Ninh Bình">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nút đăng ký -->
                <button type="submit" 
                    class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-pink-600 hover:to-purple-700 transform hover:scale-105 transition duration-300 shadow-lg">
                    Đăng ký ngay
                </button>
            </form>

            <!-- Đã có tài khoản -->
            <p class="text-center text-gray-600 mt-8 text-sm">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:text-purple-800 transition">
                    Đăng nhập ngay
                </a>
            </p>
        </div>
    </div>

    <!-- Footer -->
    <p class="text-center text-gray-500 text-xs mt-8">
        © 2025 Nguyễn Danh Trường - 2210900071 - K22CNT4
    </p>
</div>

</body>
</html>