<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Admin</title>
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

  <!-- Title -->
  <div class="text-center mt-10">
    <h1 class="text-4xl font-bold text-[#b2739f]">Selamat Datang Admin</h1>
  </div>

  <!-- Images Section -->
  <div class="flex flex-col md:flex-row justify-center items-center gap-8 px-4 mt-10 mb-20">
    <img src="{{ asset('img/admin2.png') }}" alt="Foto 2" class="w-[300px] md:w-[300px] object-cover rounded-lg shadow-md">
    <img src="{{ asset('img/admin1.png') }}" alt="Foto 1" class="w-[300px] md:w-[300px] object-cover rounded-lg shadow-md">
    <img src="{{ asset('img/admin3.png') }}" alt="Foto 3" class="w-[300px] md:w-[300px] object-cover rounded-lg shadow-md">
  </div>

</body>

</html>