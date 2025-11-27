<x-app-layout>
  <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h1 class="text-2xl font-bold text-amber-700 mb-4">Pesanan Berhasil</h1>

    @if(session('success'))
      <div class="mb-4 text-green-600 font-medium">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
      <p><strong>Order ID:</strong> {{ $order['id'] }}</p>
      <p><strong>Tanggal:</strong> {{ $order['created_at'] }}</p>
      <p><strong>Total:</strong> Rp {{ number_format($order['total'], 0, ',', '.') }}</p>
    </div>

    <h3 class="font-semibold mb-2">Detail Barang</h3>
    <div class="divide-y">
      @foreach ($order['items'] as $id => $it)
        <div class="py-2 flex justify-between">
          <div>{{ $it['name'] }} (x{{ $it['quantity'] }})</div>
          <div>Rp {{ number_format($it['price'] * $it['quantity'], 0, ',', '.') }}</div>
        </div>
      @endforeach
    </div>

    <div class="mt-6">
      <a href="{{ url('/') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg">Kembali ke Beranda</a>
    </div>
  </div>
</x-app-layout>
