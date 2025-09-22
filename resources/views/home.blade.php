<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerita Bersama</title>
    <link rel="stylesheet" href="css/output.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white">
    <!-- Navbar -->
    <nav class="bg-[#b2739f] text-white py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold">Cerita <span class="text-yellow-400">Bersama</span></h1>
        <ul class="flex space-x-28">
            <li><a href="#" class="font-semibold text-white text-sm hover:underline">HOME</a></li>
            <li><a href="{{ route('login') }}" class="font-semibold text-white text-sm hover:underline">CLASS CREATIVE</a></li>
            <li><a href="{{ route('login') }}" class="font-semibold text-white text-sm hover:underline">KRITIK & SARAN</a></li>
            <li><a href="{{ route('login') }}" class="font-semibold text-white text-sm hover:underline">KELAS SAYA</a></li>
        </ul>
        <div class="space-x-2">
            <button><a href="{{ route('login') }}" class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Masuk</a></button>
            <button><a href="{{ route('register') }}" class="bg-yellow-300 text-black px-4 py-1 rounded text-sm font-semibold hover:bg-yellow-500">Daftar</a></button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative">
        <img src="{{ asset('img/manik.png') }}" class="w-full h-auto object-cover opacity-100">
        <div class="absolute inset-0 flex flex-col items-center justify-center pb-20 text-white text-center">
            <h2 class="text-3xl font-bold">Class Creative Cerita Bersama</h2>
            <p class="text-xl">Bercerita Bersama Berbagi Sukacita</p>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section class="text-center py-28 px-6 bg-white">
        <h2 class="text-2xl font-bold">Tentang Kami</h2>
        <p class="text-gray-700 mt-4 text-lg mx-auto">
            Cerita Bersama adalah creative class yang didirikan di Malang.<br>Dibuat untuk menghilangkan kejenuhan, kepenatan, kegabutan,
            kegalauan serta ketergantungan pada smartphone.<br>Disini kita akan Bergembira, Bercanda, Berbahagia, Tertawa Ria dan
            <span class="font-bold">BerCerita Bersama</span>.
        </p>
    </section>

    <!-- Testimoni -->
    <section class="py-10 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6 text-center">Apa Kata Mereka</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($testimoni as $item)
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm italic text-gray-700">"{{ $item->isi }}"</p>
                    <p class="mt-2 text-right text-sm font-semibold text-[#b2739f]">- {{ $item->user->name }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-[#E8ECDE] text-gray-700 py-20 px-20">
        <div class="max-w-4xl mx-auto flex flex-col md:flex-row justify-between">
            <div class="flex flex-col space-y-2">
                <h3 class="font-bold text-lg">Kontak</h3>
                <a href="https://instagram.com/ceritabersama.event" target="_blank" class="block font-normal text-base hover:underline">
                    <img src="./img/instagram.png" class="inline w-4 h-4 mr-2"> @ceritabersama.event
                </a>
                <a href="https://wa.me/6289643009196" target="_blank" class="block font-normal text-base hover:underline">
                    <img src="./img/phone.png" class="inline w-4 h-4 mr-2"> +62 896-4300-9196
                </a>
                <a href="mailto:ceritabersama.workshop@gmail.com" class="block font-normal text-base hover:underline">
                    <img src="./img/mail.png" class="inline w-4 h-4 mr-2"> ceritabersama.workshop@gmail.com
                </a>
            </div>
            <div class="flex flex-col items-end">
                <img src="./img/logo.png" class="w-40 h-auto mb-2"> <!-- ukuran diperbesar -->
                <p class="text-base font-normal">copyright @ 2025 cerita bersama</p>
            </div>
        </div>
    </footer>
</body>

</html>