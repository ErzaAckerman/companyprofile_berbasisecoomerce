<x-app-layout>
  <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-amber-700">Menunggu Pembayaran</h1>
        <p class="text-gray-500 mt-2">Selesaikan pembayaran Anda sekarang.</p>
    </div>

    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 mb-6">
        <div class="flex justify-between items-center mb-2">
            <span class="text-gray-600">Order ID:</span>
            <span class="font-mono font-bold text-gray-800">{{ $order->midtrans_order_id }}</span>
        </div>
        <div class="flex justify-between items-center mb-2">
            <span class="text-gray-600">Total Tagihan:</span>
            <span class="text-2xl font-bold text-amber-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-gray-600">Status:</span>
            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 uppercase tracking-wide">
                {{ $order->payment_status }}
            </span>
        </div>
    </div>

    <h3 class="font-semibold text-lg text-gray-800 mb-4">Rincian Pesanan</h3>
    <div class="divide-y border-t border-b border-gray-100 mb-8">
      @foreach ($orders as $item)
        <div class="py-4 flex justify-between items-center">
          <div class="flex items-center gap-4">
              <!-- Gambar Produk (Optional) -->
              @if($item->product->image)
                  <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 object-cover rounded-md">
              @else
                  <div class="w-12 h-12 bg-gray-200 rounded-md flex items-center justify-center text-gray-400 text-xs">No Img</div>
              @endif
              
              <div>
                  <h4 class="font-medium text-gray-900">{{ $item->product->name }}</h4>
                  <p class="text-sm text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
              </div>
          </div>
          <div class="font-semibold text-gray-700">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</div>
        </div>
      @endforeach
    </div>

    <div class="flex flex-col sm:flex-row gap-4 justify-between items-center">
      <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">
          &larr; Lanjut Belanja
      </a>
      <button id="pay-button" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-8 py-3 rounded-xl shadow-lg transition transform hover:scale-105">
          Bayar Sekarang
      </button>
    </div>
  </div>

  {{-- Midtrans Snap.js --}}
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
  <script type="text/javascript">
      document.getElementById('pay-button').onclick = function(){
        // SnapToken acquired from previous step
        snap.pay('{{ $snapToken }}', {
          // Optional
          onSuccess: function(result){
            /* You may add your own implementation here */
            // alert("pembayaran berhasil!"); 
            console.log(result);
            window.location.href = "{{ route('products.index') }}"; // Redirect ke home atau halaman history
          },
          onPending: function(result){
            /* You may add your own implementation here */
            // alert("menunggu pembayaran!"); 
            console.log(result);
          },
          onError: function(result){
            /* You may add your own implementation here */
            // alert("pembayaran gagal!"); 
            console.log(result);
          },
          onClose: function(){
            /* You may add your own implementation here */
            // alert('anda menutup popup tanpa menyelesaikan pembayaran');
          }
        });
      };
  </script>
</x-app-layout>
