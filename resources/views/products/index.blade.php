<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Anugrah Jatiwangi - Beranda</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    html {
      scroll-behavior: smooth;
    }
    [data-lucide] {
      width: 18px;
      height: 18px;
    }
  </style>
</head>
<body class="text-gray-800">

<!-- Navbar -->
<header id="navbar" class="fixed w-full z-50 bg-white/70 backdrop-blur-md shadow-sm transition-all duration-300">
  <div class="container mx-auto flex justify-between items-center py-4 px-6">
    
    <!-- Logo dan Nama -->
    <div class="flex items-center gap-2">
      <!-- Ganti dengan logo asli -->
      <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 rounded-full">
      <div class="leading-tight">
        <span class="block text-sm font-medium text-gray-600 tracking-wide">Anugrah</span>
        <span class="block text-2xl font-bold text-amber-700 -mt-1">Jatiwangi</span>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="flex items-center space-x-6 font-medium text-gray-800">
      <a href="#home" class="hover:text-amber-700 transition scroll-link">
        <i data-lucide="home"></i> Beranda
      </a>
      <a href="#about" class="hover:text-amber-700 transition scroll-link">
        <i data-lucide="info"></i> Tentang
      </a>
      <a href="#products" class="hover:text-amber-700 transition scroll-link">
        <i data-lucide="package"></i> Produk
      </a>
      <a href="#contact" class="hover:text-amber-700 transition scroll-link">
        <i data-lucide="phone"></i> Kontak
      </a>

      @auth
        <a href="{{ route('cart.index') }}" class="hover:text-amber-700 transition">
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

<!-- Smooth Scroll Script -->
<script>
  document.querySelectorAll('.scroll-link').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('href').substring(1);
      const target = document.getElementById(targetId);
      if (target) {
        window.scrollTo({
          top: target.offsetTop - 80, // jarak agar tidak tertutup navbar
          behavior: 'smooth'
        });
      }
    });
  });
</script>


  <!-- Hero Section (Updated) -->
  <!-- Hero Section -->
<section id="home"
  class="h-screen bg-[url('{{ asset('images/pabrik1.jpg') }}')] bg-cover bg-center flex items-center text-white relative">

  <!-- Overlay -->
  <div class="absolute inset-0 bg-black bg-opacity-60"></div>

  <!-- Konten -->
  <div class="relative z-10 max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

    <!-- Left Content -->
    <div>
      <h4 class="text-amber-400 font-semibold mb-2">Sejak 1998</h4>
      <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">Pabrik Genteng Anugrah Jatiwangi</h1>
      <p class="text-lg text-gray-200 mb-8">
        Produksi ribuan genteng beton, keramik, dan metal setiap hari dengan kontrol kualitas ketat
        untuk proyek perumahan dan komersial di seluruh Indonesia.
      </p>
      <div class="flex gap-4">
        <a href="#products" class="bg-amber-600 hover:bg-amber-700 px-6 py-3 rounded-full text-white font-semibold transition">Lihat Produk</a>
        <a href="#products" class="border border-white hover:bg-white hover:text-amber-700 px-6 py-3 rounded-full font-semibold transition">Pesan Sekarang</a>
      </div>
    </div>

    <!-- Right Feature Cards -->
    <div class="grid gap-6">
      <!-- Produksi Harian -->
      <div class="bg-white bg-opacity-10 border border-white/20 backdrop-blur-md rounded-xl p-6">
        <div class="flex items-center gap-3 mb-2">
          <i data-lucide="factory" class="text-amber-400"></i>
          <h3 class="text-xl font-semibold text-white">Produksi Harian</h3>
        </div>
        <p class="text-4xl font-bold text-amber-400 mb-1">10.000+</p>
        <p class="text-gray-300 text-sm">Genteng</p>
      </div>

      <!-- Area Layanan -->
      <div class="bg-white bg-opacity-10 border border-white/20 backdrop-blur-md rounded-xl p-6">
        <div class="flex items-center gap-3 mb-2">
          <i data-lucide="truck" class="text-amber-400"></i>
          <h3 class="text-xl font-semibold text-white">Area Layanan</h3>
        </div>
        <p class="text-gray-300 text-sm">
          Pengiriman nasional melalui armada, gudang transit, dan mitra logistik tepercaya.
        </p>
      </div>

      <!-- Garansi Kualitas -->
      <div class="bg-white bg-opacity-10 border border-white/20 backdrop-blur-md rounded-xl p-6">
        <div class="flex items-center gap-3 mb-2">
          <i data-lucide="shield-check" class="text-amber-400"></i>
          <h3 class="text-xl font-semibold text-white">Garansi Kualitas</h3>
        </div>
        <p class="text-gray-300 text-sm">
          Setiap batch dilengkapi sertifikat uji kerapatan, kekuatan tekan, dan daya serap air.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Tentang Kami -->
<section id="about" class="scroll-mt-24 py-20 bg-gray-50">
  <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    <!-- Left Text -->
    <div>
      <h4 class="text-amber-600 font-semibold mb-2">Tentang Kami</h4>
      <h2 class="text-3xl font-bold mb-4">Kenapa Memilih Anugrah Jatiwangi?</h2>
      <p class="text-gray-700 mb-6">
        Kami memadukan pengalaman puluhan tahun dengan teknologi kiln modern sehingga setiap genteng menjaga presisi, daya tahan, dan estetika atap Anda.
      </p>

      <ul class="space-y-3 mb-8 text-gray-700">
        <li class="flex items-start gap-2">
          <i data-lucide="check-circle" class="text-amber-600 mt-1"></i>
          Produksi >10.000 genteng per hari dengan QC berlapis.
        </li>
        <li class="flex items-start gap-2">
          <i data-lucide="check-circle" class="text-amber-600 mt-1"></i>
          Distribusi ke seluruh Indonesia dengan tracking dan laporan realtime.
        </li>
        <li class="flex items-start gap-2">
          <i data-lucide="check-circle" class="text-amber-600 mt-1"></i>
          Garansi kualitas & layanan purna jual lengkap dengan stok suku cadang.
        </li>
      </ul>

      <div class="flex gap-4">
        <a href="#contact" class="bg-amber-600 hover:bg-amber-700 px-6 py-3 rounded-full text-white font-semibold transition">Jadwalkan Kunjungan</a>
        <a href="#projects" class="border border-amber-600 hover:bg-amber-600 hover:text-white px-6 py-3 rounded-full font-semibold transition">Lihat Sertifikasi</a>
      </div>
    </div>

    <!-- Right Image -->
    <div class="rounded-2xl overflow-hidden shadow-lg">
      <img src="{{ asset('images/test1.jpg') }}" alt="Genteng Nok Lurus Glazur Brown" class="w-full h-full object-cover">
    </div>
  </div>
</section>


<!-- Produk & Katalog -->
<section id="products" class="scroll-mt-24 bg-gray-100 py-20">
  <div class="container mx-auto px-6">
    <h3 class="text-3xl font-bold text-center mb-4 text-amber-700">Produk Unggulan</h3>
    <p class="text-center text-gray-600 mb-12">
      Pilih varian genteng terbaik sesuai kebutuhan proyek Anda. Kami siap bantu kalkulasi kebutuhan dan pengiriman.
    </p>

    <div class="grid md:grid-cols-3 gap-10">
      @foreach ($products as $product)
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition flex flex-col">
          <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex flex-col h-full">
            @csrf

            <!-- Gambar -->
            <div class="w-full aspect-w-4 aspect-h-3 overflow-hidden rounded-lg mb-4">
              {{-- Kalau ada gambar di database, pakai itu. Kalau tidak, fallback ke file di public/images --}}
              @if($product->image && file_exists(public_path('images/' . $product->image)))
                <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
              @else
                <img src="{{ asset('images/genteng' . $loop->iteration . '.png') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
              @endif
            </div>

            <!-- Nama Produk -->
            <h4 class="text-xl font-bold text-amber-700 mb-2">{{ $product->name }}</h4>

            <!-- Deskripsi -->
            <p class="text-gray-600 text-sm leading-relaxed mb-4 flex-grow">
              {{ $product->description ?? 'Deskripsi belum tersedia untuk produk ini.' }}
            </p>

            <!-- Harga dan Input Jumlah -->
            <div class="mb-4">
              <p class="text-gray-700 font-semibold">
                Harga: Rp {{ number_format($product->price, 0, ',', '.') }} /pcs
              </p>
              <div class="flex items-center gap-2 mt-2">
                <label for="qty{{ $loop->iteration }}" class="text-gray-600 text-sm">Jumlah:</label>
                <input id="qty{{ $loop->iteration }}" name="qty" type="number" min="1" value="1"
                  class="w-20 border rounded-lg px-2 py-1 text-center focus:outline-none focus:ring focus:ring-amber-300">
              </div>
            </div>

            <!-- Tombol Beli -->
            <button type="submit"
              class="mt-auto bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-2 rounded-full transition w-full">
              Beli Sekarang →
            </button>
          </form>
        </div>
      @endforeach
    </div>

    <p class="text-center text-gray-600 mt-12">
      Butuh harga grosir atau sampel fisik? Kami siap kirim dalam 24 jam.<br>
      <a href="#contact" class="text-amber-700 font-semibold hover:underline">Konsultasi Gratis</a>
    </p>
  </div>
</section>

  <!-- Map -->
  <div class="mt-10">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.17503150015!2d108.26924627480801!3d-6.748495993247944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f278fda3aaf2d%3A0x7bdf08107698a965!2sPabrik%20Genteng%20ANUGRAH!5e0!3m2!1sen!2sid!4v1761343018456!5m2!1sen!2sid"
      width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</section>

<!-- Footer -->
<footer id="footer-contact" class="bg-[#0C1A33] text-white py-14 border-t border-gray-700">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-12">

    <!-- Kolom 1 -->
    <div class="space-y-3">
      <h4 class="font-semibold">
        <span class="block text-sm text-amber-500 tracking-wide">Anugrah</span>
        <span class="block text-2xl font-bold text-white">Jatiwangi</span>
      </h4>

      <p class="text-gray-300 leading-relaxed">
        Leuweunggede, Jatiwangi,<br>
        Majalengka Regency, West Java 45454
      </p>

      <p class="text-gray-400">Senin - Sabtu, 08.00 - 17.00 WIB</p>
    </div>

    <!-- Kolom 2 -->
    <div>
      <h4 class="text-lg font-bold mb-3 text-orange-400">LINK CEPAT</h4>
      <ul class="space-y-2 text-gray-300">
        <li><a href="#products" class="hover:text-orange-400 transition">Produk</a></li>
        <li><a href="#footer-contact" class="hover:text-orange-400 transition">Kontak</a></li>
        <li><a href="#about" class="hover:text-orange-400 transition">Tentang Kami</a></li>
      </ul>
    </div>

    <!-- Kolom 3 -->
    <div>
      <h4 class="text-lg font-bold mb-3 text-orange-400">IKUTI KAMI</h4>
      <ul class="space-y-2 text-gray-300">
        <li>
          <a href="https://wa.me/6283824542306" class="hover:text-orange-400 transition" target="_blank">
            WhatsApp
          </a>
        </li>
        <li><a href="#" class="hover:text-orange-400 transition">Instagram</a></li>
      </ul>
    </div>

  </div>

  <div class="text-center text-gray-400 mt-12 border-t border-gray-700 pt-6 text-sm">
    © 2025 Pabrik Genteng Anugrah Jatiwangi. All Rights Reserved.
  </div>
</footer>


  <script>
    lucide.createIcons();
  </script>
</body>
</html>
