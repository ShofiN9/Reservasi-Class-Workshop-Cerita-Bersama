<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi</title>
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

    <!-- Section: Reservasi -->
    <section class="max-w-2xl mx-auto py-12 px-6">
        <h2 class="text-3xl font-bold text-center mb-2">Reservasi</h2>
        <p class="mb-6 text-gray-700 text-center">
            Silahkan isi data di bawah ini untuk melakukan reservasi
        </p>

        @if (session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('reservasi.store') }}" enctype="multipart/form-data" class="space-y-6 flex flex-col items-center">
            @csrf

            <!-- Hidden Kelas ID -->
            <input type="hidden" name="kelas_id" value="{{ $kelas->id }}"> {{-- pastikan $kelas dikirim dari controller --}}

            <!-- Nomor Hp -->
            <div class="w-full max-w-lg">
                <label class="block font-semibold text-lg mb-2">No.Handphone</label>
                <input name="no_hp" type="text" class="w-full h-12 border rounded-lg text-lg pl-4">
            </div>

            <!-- Aktivitas Saat Ini -->
            <div class="w-full max-w-lg">
                <label class="block font-semibold mb-2 text-lg">Aktivitas Saat Ini</label>
                <select name="aktivitas" class="w-full h-12 border rounded-lg text-lg">
                    <option>Pilih aktivitas</option>
                    <option>Pelajar</option>
                    <option>Mahasiswa</option>
                    <option>Pekerja</option>
                </select>
            </div>

            <!-- Hobi -->
            <div class="w-full max-w-lg">
                <label class="block font-semibold text-lg mb-2">Hobi</label>
                <input name="hobi" type="text" class="w-full h-12 border rounded-lg text-lg pl-4">
            </div>

            <!-- Tau Cerita Bersama -->
            <div class="w-full max-w-lg">
                <label class="block font-semibold mb-2 text-lg">Tau Cerita Bersama darimana</label>
                <select name="tau_dari" class="w-full h-12 border rounded-lg text-lg">
                    <option>Pilih aktivitas</option>
                    <option>Teman/Saudara</option>
                    <option>Instagram</option>
                    <option>Tiktok</option>
                </select>
            </div>

            <!-- Info Transfer -->
            <div class="w-full max-w-lg block font-semibold text-gray-700">
                Transfer Bank BCA a.n Juita Widyawati 4480659592
            </div>

            <!-- Upload Bukti Pembayaran -->
            <div class="w-full max-w-lg">
                <label class="block font-semibold mb-2 text-lg">Bukti Pembayaran</label>
                <input
                    type="file"
                    id="gambar"
                    name="bukti"
                    class="w-full border rounded-lg px-4 py-2 text-lg file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded file:bg-gray-200 file:text-gray-800 hover:file:bg-gray-300" />
            </div>

            <!-- Transfer Atas Nama -->
            <div class="w-full max-w-lg">
                <label class="block font-semibold mb-2 text-lg">Transfer atas nama</label>
                <input name="atas_nama" type="text" class="w-full h-12 border rounded-lg text-lg pl-4">
            </div>

            <!-- Tombol Daftar -->
            <div class="w-full max-w-lg">
                <button type="submit" class="bg-[#b2739f] text-white w-full h-12 rounded-lg text-lg font-semibold hover:bg-softGray">Daftar</button>
            </div>
        </form>

        </div>
    </section>
</body>

</html>