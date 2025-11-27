<x-app-layout>
    <div class="p-6 max-w-2xl mx-auto bg-white rounded-xl shadow-md">
        <h1 class="text-2xl font-bold text-amber-700 mb-6">Tambah Produk</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label class="font-semibold">Nama Produk</label>
                <input type="text" name="name" class="w-full border-gray-300 rounded-lg mt-1" required>
            </div>

            <div>
                <label class="font-semibold">Harga</label>
                <input type="number" name="price" class="w-full border-gray-300 rounded-lg mt-1" required>
            </div>

            <div>
                <label class="font-semibold">Deskripsi (opsional)</label>
                <textarea name="description" class="w-full border-gray-300 rounded-lg mt-1" rows="3"></textarea>
            </div>

            <div>
                <label class="font-semibold">Gambar Produk</label>
                <input type="file" name="image" class="w-full border-gray-300 rounded-lg mt-1">
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg transition">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
