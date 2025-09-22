<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas Saya</title>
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
            @auth
            <span class="text-l px-3 font-semibold text-white hover:underline">Hi, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Logout</button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- Container -->
    <div class="container mx-auto p-10">
        {{-- Notifikasi sukses --}}
        @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="rounded-lg border border-gray-300 mt-4 shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-500">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">No</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Kelas</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Tanggal</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Pukul</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Tempat</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peserta as $index => $item)
                        <tr>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->kelas->keterangan }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ \Carbon\Carbon::parse($item->kelas->tanggal)->format('d F Y') }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ \Carbon\Carbon::parse($item->kelas->jam)->format('H:i') }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->kelas->tempat }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">
                                @if ($item->status === 'disetujui')
                                <span class="bg-green-500 text-white px-4 py-1 rounded block mb-2">Disetujui</span>

                                @php
                                $sudahTestimoni = \App\Models\Testimoni::where('user_id', auth()->id())
                                ->where('kelas_id', $item->kelas->id)
                                ->exists();
                                @endphp

                                @if ($sudahTestimoni)
                                <span class="bg-gray-300 text-gray-700 px-3 py-1 rounded block">Sudah Testimoni</span>
                                @else
                                <!-- Tombol buka modal -->
                                <button class="bg-[#b2739f] text-white px-3 py-1 rounded hover:bg-[#a05e8a]"
                                    data-kelas-id="{{ $item->kelas->id }}"
                                    onclick="openModalWithData(this)">
                                    Testimoni
                                </button>
                                @endif

                                @elseif ($item->status === 'ditolak')
                                <div class="text-center">
                                    <span class="bg-red-500 text-white px-4 py-1 rounded block mb-2">Ditolak</span>
                                    @if ($item->alasan_penolakan)
                                    <p class="text-sm text-gray-700 italic">Alasan: "{{ $item->alasan_penolakan }}"</p>
                                    @endif
                                </div>
                                @else
                                <span class="bg-gray-400 text-white px-4 py-1 rounded">Belum disetujui</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Modal Testimoni -->
                <div id="testimoniModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
                    <div class="bg-white p-6 rounded shadow-md w-full max-w-md relative">
                        <button onclick="closeModal()" class="absolute top-2 right-3 text-gray-500 text-lg font-bold">&times;</button>
                        <form method="POST" action="{{ route('testimoni.store') }}">
                            @csrf
                            <input type="hidden" name="kelas_id" id="modalKelasId">
                            <label for="isi" class="block mb-2 font-semibold">Tulis Testimoni</label>
                            <textarea name="isi" id="isi" rows="4" class="w-full border rounded p-2 mb-4 text-sm" required></textarea>
                            <button type="submit" class="bg-[#b2739f] text-white px-4 py-2 rounded hover:bg-[#a05e8a] w-full">
                                Kirim Testimoni
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

<script>
    function openModalWithData(button) {
        const kelasId = button.getAttribute('data-kelas-id');
        openModal(kelasId);
    }

    function openModal(kelasId) {
        document.getElementById('testimoniModal').classList.remove('hidden');
        document.getElementById('modalKelasId').value = kelasId;

        // Fokus langsung ke textarea
        setTimeout(() => {
            document.getElementById('isi').focus();
        }, 100);
    }

    function closeModal() {
        document.getElementById('testimoniModal').classList.add('hidden');
        document.getElementById('isi').value = ''; // reset textarea
    }
</script>

</html>