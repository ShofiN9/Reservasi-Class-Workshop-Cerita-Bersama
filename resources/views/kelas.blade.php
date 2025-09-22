<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Creative</title>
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

    <!-- Section: Class Available -->
    <section class="py-16">
        <h2 class="text-center text-3xl font-bold mb-10">Class Available</h2>

        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Card  -->
                @foreach ($kelas as $item)
                <div class="bg-white shadow-lg p-4 text-center">
                    <a href="{{ route('reservasi', ['id' => $item->id]) }}">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar Kelas" class="rounded-lg mb-4 w-full object-contain">
                    </a>
                    <h3 class="text-lg font-bold">{{ $item->keterangan }}</h3>
                    @php
                    $terisi = $item->peserta->count();
                    $tersisa = $item->kuota - $terisi;
                    @endphp

                    <p class="text-gray-500">
                        Kuota {{ $item->kuota }} orang (tersisa {{ $tersisa }})
                    </p>

                </div>
                @endforeach


            </div>
        </div>
    </section>

</body>

</html>