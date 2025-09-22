<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kritik dan Saran</title>
    <link rel="stylesheet" href="css/output.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900">

    <!-- Navbar -->
    <nav class="bg-[#b2739f] text-white py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold">Cerita <span class="text-yellow-400">Bersama</span></h1>
        <ul class="flex space-x-28">
            <li><a href="{{ route('admin.dashboard_admin') }}" class="font-semibold text-white text-sm hover:underline">HOME</a></li>
            <li><a href="{{ route('admin.kelas_admin') }}" class="font-semibold text-white text-sm hover:underline">CLASS CREATIVE</a></li>
            <li><a href="{{ route('admin.kritiksaran_admin') }}" class="font-semibold text-white text-sm hover:underline">KRITIK & SARAN</a></li>
        </ul>
        <form action="{{ route('logout') }}" method="GET">
            <button class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Logout</button>
        </form>
    </nav>

    <!-- Container -->
    <div class="container mx-auto p-10">
        <div class="rounded-lg border border-gray-300 mt-4 shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                @if(session('success'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
                @endif
                <table class="w-full border-collapse border border-gray-500">
                    <thead class="bg-[#b2739f]">
                        <tr>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-white text-center">Nama</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-white text-center">Kritik</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-white text-center">Saran</th>
                            <th class="border border-gray-500 px-6 py-3 font-semibold text-white text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                        <tr class="bg-white">
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->user->name ?? 'Tidak diketahui' }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->kritik }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">{{ $item->saran }}</td>
                            <td class="border border-gray-500 px-6 py-2 text-center">
                                <form action="{{ route('admin.kritiksaran_destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded-md font-semibold">Delete</button>
                                </form>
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