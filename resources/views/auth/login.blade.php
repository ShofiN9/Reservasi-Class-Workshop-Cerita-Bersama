<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-[#B2739F]">

    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm text-center">
        <h1 class="text-2xl font-bold text-[#F4A100] mb-6">LOGIN</h1>

        @if (session('error'))
        <div class="bg-red-100 text-red-800 border border-red-400 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif


        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <label class="block">
                <input type="email" name="email" required class="w-full px-4 py-3 border-2 border-[#B2739F] rounded-lg text-gray-700 focus:outline-none focus:border-[#F4A100]" placeholder="Email" />
            </label>

            <!-- Password -->
            <label class="block">
                <input type="password" name="password" required class="w-full px-4 py-3 border-2 border-[#B2739F] rounded-lg text-gray-700 focus:outline-none focus:border-[#F4A100]" placeholder="Password" />
            </label>

            <!-- Tombol Login -->
            <button type="submit" class="w-full bg-[#F4A100] text-white font-semibold py-3 rounded-lg shadow-md hover:bg-yellow-600 transition">
                Login
            </button>

            <!-- Link ke Register -->
            <p class="text-sm text-gray-700 mt-4">
                Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-black hover:underline">Daftar</a>
            </p>
        </form>
    </div>

</body>

</html>