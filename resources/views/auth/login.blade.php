<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Mỹ phẩm cao cấp</title>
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
<body class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-100 flex items-center justify-center px-4">

<div class="w-full max-w-md">
    <!-- Card chính -->
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Header với logo hoặc tiêu đề -->
        <div class="bg-gradient-to-r from-pink-500 to-purple-600 py-8 px-10 text-center">
            <h1 class="text-3xl font-bold text-white">BeautyStore-Nguyễn Danh Trường </h1>
            <p class="text-pink-100 mt-2 text-sm">Chào mừng quay trở lại!</p>
        </div>

        <!-- Form đăng nhập -->
        <div class="p-8 lg:p-10">
            <h2 class="text-2xl font-semibold text-gray-800 text-center mb-8">Đăng nhập tài khoản</h2>

            <!-- Hiển thị lỗi nếu có -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Session status (sai mật khẩu, đăng xuất thành công, v.v.) -->
            @if (session('status'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input 
                        id="email"
                        name="email" 
                        type="email" 
                        value="{{ old('email') }}"
                        required 
                        autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        placeholder="nhập email của bạn">
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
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

                <!-- Remember me & Quên mật khẩu -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500">
                        <span class="ml-2 text-gray-600">Ghi nhớ đăng nhập</span>
                    </label>

                   <a href="{{ route('password.request') }}" class="text-purple-600 hover:text-purple-800 font-medium transition">
                     Quên mật khẩu?
                    </a>
                </div>

                <!-- Nút đăng nhập -->
                <button type="submit" 
                    class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-pink-600 hover:to-purple-700 transform hover:scale-105 transition duration-300 shadow-lg">
                    Đăng nhập
                </button>
            </form>

            <!-- Đăng ký -->
            <p class="text-center text-gray-600 mt-8 text-sm">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="text-purple-600 font-semibold hover:text-purple-800 transition">
                    Đăng ký ngay
                </a>
            </p>
        </div>
    </div>

    <!-- Footer nhỏ -->
    <p class="text-center text-gray-500 text-xs mt-8">
        © 2025 Nguyễn Danh Trường - 2210900071 - K22CNT4
    </p>
</div>

</body>
</html>