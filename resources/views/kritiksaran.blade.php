<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kritik & Saran</title>
    <link rel="stylesheet" href="css/output.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900">

    <!-- Navbar -->
    <nav class="bg-[#b2739f] text-white py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold">Cerita <span class="text-yellow-400">Bersama</span></h1>
        <ul class="flex space-x-28">
            <li><a href="{{ route('kelas') }}" class="font-semibold text-white text-sm hover:underline">CLASS CREATIVE</a></li>
            <li><a href="{{ route('kelassaya') }}" class="font-semibold text-white text-sm hover:underline">KELAS SAYA</a></li>
            <li><a href="{{ route('kritiksaran') }}" class="font-semibold text-white text-sm hover:underline">KRITIK & SARAN</a></li>
        </ul>
        <div class="flex items-center space-x-4">
            <span class="text-l px-3 font-semibold text-white hover:underline">Hi, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="GET">
                <button class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Section: Kritik & Saran -->
    <section class="max-w-2xl mx-auto py-12 px-6">
        <h2 class="text-3xl font-bold text-center mb-4">Kritik & Saran</h2>
        <p class="mb-6 text-gray-700 text-center font-normal">Kritik dan Saran dari kawan-kawan sangat membantu Cerita Bersama agar tumbuh menjadi lebih baik lagi</p>

        @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
            class="mb-4 text-green-700 bg-green-100 border border-green-300 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('kritiksaran.store') }}" class="w-2/3 mx-auto space-y-6">
            @csrf

            <!-- Kritik -->
            <div class="mb-6">
                <label class="block font-semibold mb-1 text-lg">Kritik untuk Cerita Bersama</label>
                <textarea name="kritik" class="w-full border rounded p-2 h-24 resize-none"></textarea>
            </div>

            <!-- Saran -->
            <div class="mb-6">
                <label class="block font-semibold mb-1 text-lg">Saran untuk Cerita Bersama</label>
                <textarea name="saran" class="w-full border rounded p-2 h-24 resize-none"></textarea>
            </div>

            <!-- Tombol Kirim -->
            <div class="flex justify-center py-4">
                <button class="bg-[#b2739f] text-white w-full max-w-lg h-12 rounded-lg text-lg font-semibold hover:bg-softGray">
                    Kirim
                </button>
            </div>
        </form>
    </section>

</body>

</html>