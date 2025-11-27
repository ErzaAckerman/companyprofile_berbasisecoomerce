<x-app-layout>
  <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h1 class="text-3xl font-bold text-amber-700 mb-6">Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
      @csrf

      {{-- NAME --}}
      <div class="mb-4">
        <label class="block font-semibold text-gray-700 mb-2">Nama Lengkap</label>
        <input type="text" name="nama" class="w-full border rounded-lg p-3" required>
      </div>

      {{-- PHONE --}}
      <div class="mb-4">
        <label class="block font-semibold text-gray-700 mb-2">Nomor Telepon</label>
        <input type="text" name="telepon" class="w-full border rounded-lg p-3" required>
      </div>

      {{-- ADDRESS --}}
      <div class="mb-4">
        <label class="block font-semibold text-gray-700 mb-2">Alamat Lengkap</label>
        <textarea name="alamat" class="w-full border rounded-lg p-3" rows="3" required></textarea>
      </div>

      <h2 class="text-xl font-semibold mb-3 text-gray-800">Ringkasan Pesanan</h2>

      <div class="divide-y">
        @foreach ($cart as $id => $item)
          <div class="flex justify-between py-2">
            <p>{{ $item['name'] }} (x{{ $item['quantity'] }})</p>
            <p>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
          </div>
        @endforeach
      </div>

      <div class="mt-4 flex justify-between font-bold text-lg">
        <p>Total:</p>
        <p>Rp {{ number_format($total, 0, ',', '.') }}</p>
      </div>

      <div class="mt-6 text-right">
        <button type="submit"
          class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-lg transition">
          Proses Pesanan →
        </button>
      </div>

    </form>
  </div>
</x-app-layout>
