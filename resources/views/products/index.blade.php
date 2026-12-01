
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-gray-950 text-white px-8 py-5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold">
                Gadget<span class="text-blue-500">Hub.</span>
            </a>
            <a href="/" class="text-gray-300 hover:text-white">Beranda</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="mb-10">
            <p class="text-blue-600 font-semibold">KOLEKSI GADGETHUB</p>
            <h1 class="text-4xl font-bold mt-2">Semua Produk</h1>
            <p class="text-gray-500 mt-2">
                Temukan gadget terbaik untuk kebutuhan Anda.
            </p>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach($products as $product)
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                        <div class="h-52 bg-gray-200 flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-gray-400">Belum ada gambar</span>
                            @endif
                        </div>

                        <div class="p-5">
                            <p class="text-sm text-blue-600">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </p>

                            <h2 class="font-bold text-lg mt-2">
                                {{ $product->name }}
                            </h2>

                            <p class="text-gray-500 text-sm mt-2">
                                {{ Str::limit($product->description, 65) }}
                            </p>

                            <p class="text-xl font-bold mt-4">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                Stok: {{ $product->stock }}
                            </p>

<form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf
    <button
        type="submit"
        class="w-full bg-blue-700 text-white py-2 rounded-lg mt-4 text-sm font-semibold hover:bg-blue-800 transition">
        + Keranjang
    </button>
</form>

                        </div>

                    </div>
                @endforeach

            </div>
        @else
            <div class="bg-white rounded-2xl p-12 text-center">
                <h2 class="text-xl font-bold">Belum Ada Produk</h2>
                <p class="text-gray-500 mt-2">
                    Produk akan ditampilkan di sini setelah ditambahkan.
                </p>
            </div>
        @endif

    </main>

</body>
</html>
