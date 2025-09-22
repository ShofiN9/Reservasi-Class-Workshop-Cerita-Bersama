<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex items-center justify-center min-h-screen bg-[#B2739F]">

    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm text-center">
        <h1 class="text-2xl font-bold text-[#F4A100] mb-6">REGISTER</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Nama -->
            <label class="block">
                <input type="text" name="name" required class="w-full px-4 py-3 border-2 border-[#B2739F] rounded-lg text-gray-700 focus:outline-none focus:border-[#F4A100]" placeholder="Nama" />
            </label>

            <!-- Email -->
            <label class="block">
                <input type="email" name="email" required class="w-full px-4 py-3 border-2 border-[#B2739F] rounded-lg text-gray-700 focus:outline-none focus:border-[#F4A100]" placeholder="Email" />
            </label>

            <!-- Password -->
            <label class="block">
                <input type="password" name="password" required class="w-full px-4 py-3 border-2 border-[#B2739F] rounded-lg text-gray-700 focus:outline-none focus:border-[#F4A100]" placeholder="Password" />
            </label>

            <!-- Confirm Password -->
            <label class="block">
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 border-2 border-[#B2739F] rounded-lg text-gray-700 focus:outline-none focus:border-[#F4A100]" placeholder="Konfirmasi Password" />
            </label>

            <!-- Tombol Register -->
            <button type="submit" class="w-full bg-[#F4A100] text-white font-semibold py-3 rounded-lg shadow-md hover:bg-yellow-600 transition">
                Register 
            </button>

            <p class="text-sm text-gray-700 mt-4">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-black hover:underline">Login</a>
            </p>
        </form>
    </div>

</body>
</html>