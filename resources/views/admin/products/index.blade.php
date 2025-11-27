<x-app-layout>
    <div class="p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-amber-700">🧱 Kelola Produk</h1>
            <a href="{{ route('admin.products.create') }}"
               class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-lg shadow transition">
                + Tambah Produk
            </a>
        </div>

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 border border-green-300 rounded-lg px-4 py-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Produk -->
        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-amber-700 text-white">
                    <tr>
                        <th class="p-3">Gambar</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">
                                @if($product->image)
                                    @php
                                        $imagePath = file_exists(public_path('images/' . $product->image))
                                            ? asset('images/' . $product->image)
                                            : asset('storage/' . $product->image);
                                    @endphp
                                    <img src="{{ $imagePath }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-lg object-cover border">
                                @else
                                    <span class="text-gray-400 italic">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="p-3 font-medium">{{ $product->name }}</td>
                            <td class="p-3 text-gray-700">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="p-3 text-gray-500 text-sm">{{ Str::limit($product->description, 40, '...') }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a> |
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                            class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500">Belum ada produk yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
