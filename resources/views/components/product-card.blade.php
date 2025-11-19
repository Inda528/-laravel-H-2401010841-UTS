<div class="bg-white rounded-2xl shadow-lg p-4 hover:shadow-2xl hover:scale-10 transition-transform duration-40 flex flex-col">

    <!-- Gambar produk kecil -->
    <div class="overflow-hidden rounded-xl mb-4">
        <img src="{{ $gambar }}" 
             alt="{{ $nama }}" 
             class="w-full h-24 md:h-32 object-cover object-center">
    </div>

    <!-- Nama produk -->
    <h3 class="text-lg md:text-xl font-semibold text-gray-800 hover:text-pink-40 transition-colors duration-40 truncate">
        {{ $nama }}
    </h3>

    <!-- Harga produk -->
    <p class="text-pink-600 font-bold text-md md:text-lg mt-2">
        Rp {{ $harga }}
    </p>

    <!-- Tombol beli opsional -->
    @if(isset($showButton) && $showButton)
        <button class="mt-4 w-full bg-pink-500 hover:bg-pink-40 text-white font-semibold py-3 rounded-lg transition-colors duration-40 text-base">
            Beli Sekarang
        </button>
    @endif
</div>
