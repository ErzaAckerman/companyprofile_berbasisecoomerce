<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang Belanja - Pabrik Genteng Anugrah Jatiwangi</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- Navbar -->
  <header id="navbar" class="fixed w-full z-50 bg-white/70 backdrop-blur-md shadow-sm transition-all duration-300">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">

      <!-- Logo -->
      <div class="flex items-center gap-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 rounded-full">
        <div class="leading-tight">
          <span class="block text-sm font-medium text-gray-600 tracking-wide">Anugrah</span>
          <span class="block text-2xl font-bold text-amber-700 -mt-1">Jatiwangi</span>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex items-center space-x-6 font-medium text-gray-800">
        <a href="{{ url('/') }}" class="hover:text-amber-700 transition scroll-link"><i data-lucide="home"></i> Beranda</a>
        <a href="{{ url('/#about') }}" class="hover:text-amber-700 transition scroll-link"><i data-lucide="info"></i> Tentang</a>
        <a href="{{ url('/#products') }}" class="hover:text-amber-700 transition scroll-link"><i data-lucide="package"></i> Produk</a>
        <a href="{{ url('/#contact') }}" class="hover:text-amber-700 transition scroll-link"><i data-lucide="phone"></i> Kontak</a>

        @auth
          <a href="{{ route('cart.index') }}" class="hover:text-amber-700 transition text-amber-700 font-semibold">
            <i data-lucide="shopping-cart"></i> Keranjang
          </a>
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="hover:text-amber-700 transition">
              <i data-lucide="log-out"></i> Logout
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="hover:text-amber-700 transition">
            <i data-lucide="log-in"></i> Login
          </a>
        @endauth
      </nav>
    </div>
  </header>

  <!-- Spacer -->
  <div class="pt-24"></div>

  <!-- Halaman Keranjang -->
  <section class="container mx-auto px-6 py-16">
    <h2 class="text-4xl font-bold text-center text-amber-700 mb-10">Keranjang Belanja Anda</h2>

    @if (empty($cart))
      <div class="bg-white rounded-2xl shadow-md p-10 text-center">
        <p class="text-gray-500 text-lg mb-4">Keranjang Anda masih kosong 😢</p>
        <a href="{{ url('/#products') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-full inline-block transition">Lihat Produk</a>
      </div>
    @else
      <div class="bg-white shadow-lg rounded-2xl p-6 overflow-x-auto">
        <table class="w-full table-auto border-collapse">
          <thead>
            <tr class="bg-amber-700 text-white">
              <th class="p-3 text-left">Produk</th>
              <th class="p-3 text-center">Harga</th>
              <th class="p-3 text-center">Jumlah</th>
              <th class="p-3 text-center">Subtotal</th>
              <th class="p-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
  @php $total = 0; @endphp
  @foreach ($cart as $id => $item)
    @php 
      $subtotal = $item['price'] * $item['quantity']; 
      $total += $subtotal; 
    @endphp
    <tr class="border-b hover:bg-gray-50">
      <td class="p-3 flex items-center gap-3">
        <img src="{{ asset('images/' . $item['image']) }}" 
             alt="{{ $item['name'] }}" 
             class="w-16 h-16 object-cover rounded-lg">
        <span>{{ $item['name'] }}</span>
      </td>
      <td class="p-3 text-center">
        Rp {{ number_format($item['price'], 0, ',', '.') }}
      </td>
      <td class="p-3 text-center">
        {{ $item['quantity'] }}
      </td>
      <td class="p-3 text-center font-semibold text-amber-700">
        Rp {{ number_format($subtotal, 0, ',', '.') }}
      </td>
      <td class="p-3 text-center">
        <form action="{{ route('cart.remove', $id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="text-red-600 hover:text-red-700 hover:underline">
            Hapus
          </button>
        </form>
      </td>
    </tr>
  @endforeach
</tbody>

        </table>

        <div class="text-right mt-6">
          <h3 class="text-xl font-bold text-gray-800">Total: 
            <span class="text-amber-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
          </h3>
          <a href="{{ route('checkout.page') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-full inline-block mt-4 transition">Lanjut ke Checkout</a>
        </div>
      </div>
    @endif
  </section>

  <!-- Footer -->
  <footer class="bg-[#0C1A33] text-white py-12 border-t border-gray-700">
    <div class="container mx-auto px-6 grid md:grid-cols-3 gap-10">

      <!-- Kolom 1 -->
      <div>
        <h4 class="font-semibold mb-2">
          <span class="block text-sm text-amber-500 tracking-wide">Anugrah</span>
          <span class="block text-2xl font-bold text-white">Jatiwangi</span>
        </h4>
        <p class="text-gray-300 mb-4">Leuweunggede, Jatiwangi, Majalengka Regency, West Java 45454</p>
        <p class="text-gray-400">Senin - Sabtu, 08.00 - 17.00 WIB</p>
      </div>

      <!-- Kolom 2 -->
      <div>
        <h4 class="text-lg font-bold mb-3 text-orange-400">LINK CEPAT</h4>
        <ul class="space-y-2 text-gray-300">
          <li><a href="#produk" class="hover:text-orange-400 transition">Produk</a></li>
          <li><a href="#contact" class="hover:text-orange-400 transition">Kontak</a></li>
          <li><a href="#about" class="hover:text-orange-400 transition">Tentang Kami</a></li>
        </ul>
      </div>

      <!-- Kolom 3 -->
      <div>
        <h4 class="text-lg font-bold mb-3 text-orange-400">IKUTI KAMI</h4>
        <ul class="space-y-2 text-gray-300">
          <li><a href="#" class="hover:text-orange-400 transition">WhatsApp</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Instagram</a></li>
        </ul>
      </div>
    </div>

    <div class="text-center text-gray-400 mt-10 border-t border-gray-700 pt-6 text-sm">
      © 2025 Pabrik Genteng Anugrah Jatiwangi. All Rights Reserved.
    </div>
  </footer>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>lucide.createIcons();</script>
</body>
</html>
