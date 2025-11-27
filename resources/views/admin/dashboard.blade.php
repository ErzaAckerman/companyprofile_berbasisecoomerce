<x-app-layout>
    <div class="p-8 bg-gray-50 min-h-screen">

        <!-- Judul Dashboard -->
        <h1 class="text-3xl font-bold text-amber-700 mb-2">Dashboard Admin</h1>
        <p class="text-gray-600">
            Selamat datang, <span class="font-semibold">{{ auth()->user()->name }}</span> 👋
        </p>

        <!-- Statistik Ringkas -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white shadow-md rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-amber-700">{{ $totalProducts ?? 0 }}</h2>
                <p class="text-gray-600 mt-2">Total Produk</p>
            </div>
            <div class="bg-white shadow-md rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-green-700">{{ $newOrders ?? 0 }}</h2>
                <p class="text-gray-600 mt-2">Pesanan Baru</p>
            </div>
            <div class="bg-white shadow-md rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-blue-700">{{ $activeAdmins ?? 0 }}</h2>
                <p class="text-gray-600 mt-2">Admin Aktif</p>
            </div>
        </div>

        <!-- Navigasi Cepat -->
        <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <a href="{{ route('admin.products.index') }}"
               class="bg-amber-600 text-white p-6 rounded-xl shadow hover:bg-amber-700 transition text-center flex flex-col items-center justify-center">
                <span class="text-3xl mb-2">🧱</span>
                <span class="font-semibold text-lg">Kelola Produk</span>
                <p class="text-sm text-amber-100 mt-1">Tambah, ubah, dan hapus produk</p>
            </a>

            <a href="{{ route('admin.pesanan') }}"
               class="bg-green-600 text-white p-6 rounded-xl shadow hover:bg-green-700 transition text-center flex flex-col items-center justify-center">
                <span class="text-3xl mb-2">📦</span>
                <span class="font-semibold text-lg">Lihat Pesanan</span>
                <p class="text-sm text-green-100 mt-1">Pantau pesanan pelanggan</p>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="bg-blue-600 text-white p-6 rounded-xl shadow hover:bg-blue-700 transition text-center flex flex-col items-center justify-center">
                <span class="text-3xl mb-2">⚙️</span>
                <span class="font-semibold text-lg">Edit Profil</span>
                <p class="text-sm text-blue-100 mt-1">Ubah informasi akun admin</p>
            </a>
        </div>

    </div>
</x-app-layout>
