<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'CV Genteng Nusantara' }}</title>

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

  <!-- Tailwind & JS -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

  <!-- Navbar -->
  <nav class="bg-amber-700 text-white shadow-lg fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

      <!-- Logo -->
      <div class="flex items-center space-x-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 rounded-md">
        <a href="/" class="text-2xl font-bold tracking-wide hover:text-amber-200 transition">
          CV Genteng Nusantara
        </a>
      </div>

      <!-- Menu -->
      <div class="space-x-6 text-sm font-medium hidden md:flex">
        @auth
          @if(Auth::user()->role === 'admin')
            {{-- 🔸 Menu Admin --}}
            <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-200 transition">Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="hover:text-amber-200 transition">Kelola Produk</a>
            <a href="{{ route('admin.pesanan') }}" class="hover:text-amber-200 transition">Pesanan</a>
          @else
            {{-- 🔸 Menu User --}}
            <a href="/" class="hover:text-amber-200 transition">Beranda</a>
            <a href="#about" class="hover:text-amber-200 transition">Tentang</a>
            <a href="{{ route('products.index') }}" class="hover:text-amber-200 transition">Produk</a>
            <a href="#projects" class="hover:text-amber-200 transition">Proyek</a>
            <a href="#contact" class="hover:text-amber-200 transition">Kontak</a>
            <a href="{{ route('cart.index') }}" class="hover:text-amber-200 transition">Keranjang</a>
          @endif

          {{-- Profil & Logout --}}
          <a href="{{ route('profile.edit') }}" class="hover:text-blue-200 transition">Profil</a>
          <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="hover:text-red-300 transition">Logout</button>
          </form>
        @else
          {{-- 🔸 Menu Tamu --}}
          <a href="/" class="hover:text-amber-200 transition">Beranda</a>
          <a href="#about" class="hover:text-amber-200 transition">Tentang</a>
          <a href="{{ route('products.index') }}" class="hover:text-amber-200 transition">Produk</a>
          <a href="#projects" class="hover:text-amber-200 transition">Proyek</a>
          <a href="#contact" class="hover:text-amber-200 transition">Kontak</a>
          <a href="{{ route('login') }}" class="hover:text-amber-200 transition">Masuk</a>
        @endauth
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="pt-28 pb-10 min-h-screen max-w-7xl mx-auto px-6">
    {{ $slot }}
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-300 py-6 text-center border-t border-gray-700">
    <p class="text-sm">
      &copy; {{ date('Y') }}
      <span class="font-semibold text-amber-400">CV Genteng Nusantara</span>.
      Semua Hak Dilindungi.
    </p>
  </footer>

</body>
</html>
