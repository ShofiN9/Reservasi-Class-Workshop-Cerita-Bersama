<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Kelas</title>
  <link rel="stylesheet" href="{{ asset('css/output.css') }}" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans">

  <!-- Navbar -->
  <nav class="bg-[#b2739f] text-white py-4 px-6 flex justify-between items-center">
    <h1 class="text-xl font-bold">Cerita <span class="text-yellow-400">Bersama</span></h1>
    <ul class="flex space-x-28">
      <li><a href="{{ route('admin.dashboard_admin') }}" class="font-semibold text-white text-sm hover:underline">HOME</a></li>
      <li><a href="{{ route('admin.kelas_admin') }}" class="font-semibold text-white text-sm hover:underline">CLASS CREATIVE</a></li>
      <li><a href="{{ route('admin.kritiksaran_admin') }}" class="font-semibold text-white text-sm hover:underline">KRITIK&SARAN</a></li>
    </ul>
    <form action="{{ route('logout') }}" method="GET">
      <button class="bg-white text-black px-4 py-1 rounded text-sm font-semibold hover:bg-softGray">Logout</button>
    </form>
  </nav>

  <!-- Form Edit -->
  <main class="max-w-2xl mx-auto py-12 px-6">

    @if(session('success'))
    <div
      x-data="{ show: true }"
      x-show="show"
      x-init="setTimeout(() => show = false, 3000)"
      class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
      {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('kelas.update', $kelas->id) }}" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded-lg shadow-md border border-gray-200">
      @csrf
      @method('PUT')

      <!-- Gambar -->
      <div>
        <label for="gambar" class="block text-lg font-semibold mb-2">Gambar</label>
        <input
          type="file"
          id="gambar"
          name="gambar"
          accept="image/*"
          onchange="previewImage(event)"
          class="w-full border border-gray-300 rounded-md px-4 py-2 text-sm" />

        <!-- Gambar Lama -->
        <img id="gambarLama" src="{{ asset('storage/' . $kelas->gambar) }}" class="w-32 mt-2 rounded" alt="Gambar Lama">

        <!-- Preview Gambar Baru -->
        <img id="previewBaru" class="w-32 mt-2 rounded hidden" alt="Preview Gambar Baru" />
      </div>

      <!-- Keterangan -->
      <div>
        <label for="keterangan" class="block text-lg font-semibold mb-2">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="4" class="w-full border border-gray-300 rounded-md px-4 py-2 text-sm resize-none">{{ $kelas->keterangan }}</textarea>
      </div>

      <!-- Tanggal -->
      <div>
        <label for="tanggal" class="block text-lg font-semibold mb-2">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="{{ $kelas->tanggal }}" class="w-full border border-gray-300 rounded-md px-4 py-2 text-sm" />
      </div>

      <!-- Jam -->
      <div>
        <label for="jam" class="block text-lg font-semibold mb-2">Jam</label>
        <input type="time" id="jam" name="jam" value="{{ $kelas->jam }}" class="w-full border border-gray-300 rounded-md px-4 py-2 text-sm" />
      </div>

      <!-- Tempat -->
      <div>
        <label for="tempat" class="block text-lg font-semibold mb-2">Tempat</label>
        <textarea id="tempat" name="tempat" rows="4" class="w-full border border-gray-300 rounded-md px-4 py-2 text-sm resize-none">{{ $kelas->tempat }}</textarea>
      </div>


      <!-- Kuota -->
      <div>
        <label for="kuota" class="block text-lg font-semibold mb-2">Kuota Peserta</label>
        <input type="number" id="kuota" name="kuota" value="{{ $kelas->kuota }}" class="w-full border border-gray-300 rounded-md px-4 py-2 text-sm" />
      </div>

      <!-- Tombol -->
      <div>
        <button type="submit" class="bg-[#b2739f] text-white font-semibold px-6 py-2 rounded transition">
          Update
        </button>
      </div>
    </form>
  </main>
  <script>
    function previewImage(event) {
      const file = event.target.files[0];
      const preview = document.getElementById('previewBaru');
      const lama = document.getElementById('gambarLama');

      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        if (lama) lama.classList.add('hidden');
      }
    }
  </script>


</body>

</html>