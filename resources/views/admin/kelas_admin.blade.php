<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelas Admin</title>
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

  <!-- Content -->
  <main class="p-6 bg-white min-h-screen">
    <div class="flex justify-end mb-4">
      <a href="{{ route('admin.tambahkelas_admin') }}" class="bg-[#E8ECDE] text-black border border-black px-4 py-2 rounded-md font-semibold">Tambah</a>
    </div>


    @if(session('success'))
    <div
      x-data="{ show: true }"
      x-show="show"
      x-init="setTimeout(() => show = false, 3000)"
      class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
      {{ session('success') }}
    </div>
    @endif

    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-[#b2739f] text-white">
          <th class="py-3 px-4">Gambar</th>
          <th class="py-3 px-4">Keterangan</th>
          <th class="py-3 px-4">Action</th>
          <th class="py-3 px-4">Peserta</th>
          <th class="py-3 px-4">Testimoni</th>
        </tr>
      </thead>
      <tbody class="text-black">

        <!-- Row  -->
        @foreach ($kelas as $item)
        <tr class="bg-[#E8ECDE] border-b">
          <td class="py-4 px-4">
            <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar Kelas" class="w-24 h-auto rounded-md" />
          </td>
          <td class="py-4 px-4 font-bold text-lg">{{ $item->keterangan }}</td>
          <td class="py-4 px-4 space-x-2">
            <!-- Edit -->
            <a href="{{ route('kelas.edit', $item->id) }}" class="bg-[#FEA817] text-black px-4 py-1 rounded-md font-semibold">edit</a>

            <!-- Delete -->
            <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="bg-red-500 text-white px-4 py-1 rounded-md font-semibold">delete</button>
            </form>
          </td>
          <td class="py-4 px-4">
            <a href="{{ route('admin.peserta_by_kelas', ['id' => $item->id]) }}" class="bg-[#b2739f] text-white px-4 py-1 rounded-md font-semibold inline-block">peserta</a>
          </td>
          <td class="py-4 px-4">
            <a href="{{ route('admin.testimoni_by_kelas', ['id' => $item->id]) }}" class="bg-[#b2739f] text-white px-4 py-1 rounded-md font-semibold inline-block">Testimoni</a>
          </td>
        </tr>
        @endforeach

      </tbody>
    </table>
  </main>
</body>

</html>