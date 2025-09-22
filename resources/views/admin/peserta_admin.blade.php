<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peserta Kelas</title>
    <link rel="stylesheet" href="css/output.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900">

    <!-- Navbar -->
    <nav class="bg-[#b2739f] text-white py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold">Cerita <span class="text-yellow-400">Bersama</span></h1>
        <ul class="flex space-x-28">
            <li><a href="#" class="font-semibold text-white text-sm hover:underline">HOME</a></li>
            <li><a href="{{ route('admin.kelas_admin') }}" class="font-semibold text-white text-sm hover:underline">CLASS CREATIVE</a></li>
            <li><a href="{{ route('admin.kritiksaran_admin') }}" class="font-semibold text-white text-sm hover:underline">KRITIK & SARAN</a></li>
        </ul>
        <form action="{{ route('logout') }}" method="GET">
            <button class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Logout</button>
        </form>
    </nav>


    <!-- Container -->
    <div class="container mx-auto p-10">
        <!-- Tombol Download Excel -->
        <div class="flex justify-end mb-4">
            <a href="{{ route('export.peserta', ['kelas_id' => $kelas->id]) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Download Peserta
            </a>
        </div>
        <div class="rounded-lg border border-gray-300 mt-4 shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-500">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Nama</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">No.hp</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Bukti Pembayaran</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peserta as $item)
                        <tr class="bg-white">
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->user->name }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->no_hp }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">
                                <img src="{{ asset('storage/' . $item->bukti) }}" alt="Bukti" class="w-24 h-24 object-contain mx-auto rounded">
                            </td>
                            <td class="border border-gray-500 px-6 py-2 text-center">
                                @if ($item->status === 'disetujui')
                                <span class="bg-green-500 text-white px-4 py-1 rounded block">Sudah disetujui</span>
                                @elseif ($item->status === 'ditolak')
                                <span class="bg-red-500 text-white px-4 py-1 rounded block">Ditolak</span>
                                @else
                                <div class="flex justify-center space-x-2">
                                    <form method="POST" action="{{ route('peserta.setujui', $item->id) }}"
                                        onsubmit="return confirm('Yakin ingin menyetujui peserta ini?')">
                                        @csrf
                                        <button type="submit" class="bg-[#b2739f] text-white px-4 py-1 rounded hover:bg-[#a05b8b] transition">
                                            Setujui
                                        </button>
                                    </form>

                                    <button class="bg-red-500 text-white px-4 py-1 rounded hover:bg-red-600 transition"
                                        data-peserta-id="{{ $item->id }}"
                                        onclick="openModalTolak(this)">
                                        Tolak
                                    </button>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal Tolak -->
    <div id="modalTolak" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-md w-full max-w-md relative">
            <button onclick="closeModalTolak()" class="absolute top-2 right-3 text-gray-500 text-lg font-bold">&times;</button>
            <form method="POST" action="{{ route('peserta.tolak', 0) }}" id="formTolakPeserta">
                @csrf
                <input type="hidden" name="peserta_id" id="pesertaIdTolak">
                <label for="alasanTolak" class="block mb-2 font-semibold">Alasan Penolakan</label>
                <textarea name="alasan" id="alasanTolak" rows="4" class="w-full border rounded p-2 mb-4 text-sm" required></textarea>
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 w-full">
                    Kirim Penolakan
                </button>
            </form>
        </div>
    </div>
</body>
<script>
    function openModalTolak(button) {
        const pesertaId = button.getAttribute('data-peserta-id');
        const form = document.getElementById('formTolakPeserta');
        const input = document.getElementById('pesertaIdTolak');

        // Set action URL sesuai ID peserta
        form.action = `/peserta/${pesertaId}/tolak`;
        input.value = pesertaId;

        document.getElementById('modalTolak').classList.remove('hidden');
        setTimeout(() => {
            document.getElementById('alasanTolak').focus();
        }, 100);
    }

    function closeModalTolak() {
        document.getElementById('modalTolak').classList.add('hidden');
        document.getElementById('alasanTolak').value = '';
    }
</script>

</html>