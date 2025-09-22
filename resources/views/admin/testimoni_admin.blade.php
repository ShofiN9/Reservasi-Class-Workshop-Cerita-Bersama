<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimoni Kelas</title>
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
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Logout</button>
        </form>
    </nav>

    <!-- Container -->
    <div class="container mx-auto p-10">
        <div class="rounded-lg border border-gray-300 mt-4 shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-500">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Nama</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Testimoni</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-gray-900 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($testimoni as $item)
                        <tr class="bg-white">
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->user->name }}</td>

                            <td class="border border-gray-500 px-6 py-2 text-center">
                                {{ $item->isi ?? '-' }}
                            </td>

                            <td class="border border-gray-500 px-6 py-2 text-center space-y-1">
                                @if ($item->status === 'disetujui')
                                <form method="POST" action="{{ route('testimoni.sembunyikan', $item->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-yellow-500 text-white px-4 py-1 rounded hover:bg-yellow-600 w-full">
                                        Sembunyikan
                                    </button>
                                </form>
                                @else
                                <form method="POST" action="{{ route('testimoni.setujui', $item->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-[#b2739f] text-white px-4 py-1 rounded hover:bg-[#a05b8b] w-full">
                                        Tampilkan
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>