<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - TruongCosmetics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-pink-50 to-purple-100 flex items-center justify-center px-4">

<div class="w-full max-w-md">

    <!-- Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

        <!-- Header -->
        <div class="py-8 px-8 text-center border-b">
            <h1 class="text-3xl font-bold text-purple-600">
                Truong<span class="text-pink-500">Cosmetics</span>
            </h1>
            <p class="text-gray-500 mt-2 text-sm">
                Đăng nhập để tiếp tục mua sắm
            </p>
        </div>

        <!-- Content -->
        <div class="p-8">

            <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">
                Đăng nhập tài khoản
            </h2>

            <!-- Errors -->
            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Status -->
            @if (session('status'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="email@example.com"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-purple-400 focus:border-purple-400
                               outline-none transition">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Mật khẩu
                    </label>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-purple-400 focus:border-purple-400
                               outline-none transition">
                </div>

                <!-- Options -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-600">
                        <input type="checkbox" name="remember"
                               class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                        Ghi nhớ
                    </label>

                    <a href="{{ route('password.request') }}"
                       class="text-purple-600 hover:underline">
                        Quên mật khẩu?
                    </a>
                </div>

                <!-- Button -->
                <button type="submit"
                    class="w-full bg-purple-600 hover:bg-purple-700
                           text-white font-semibold py-3 rounded-lg
                           transition shadow">
                    Đăng nhập
                </button>
            </form>

            <!-- Register -->
            <p class="text-center text-gray-600 text-sm mt-6">
                Chưa có tài khoản?
                <a href="{{ route('register') }}"
                   class="text-purple-600 font-semibold hover:underline">
                    Đăng ký ngay
                </a>
            </p>
        </div>
    </div>

    <!-- Footer -->
    <p class="text-center text-gray-400 text-xs mt-6">
        © 2025 Nguyễn Danh Trường - 2210900071 - K22CNT4
    </p>

</div>

</body>
</html>
