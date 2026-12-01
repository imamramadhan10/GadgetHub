
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GadgetHub - Online Electronics Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- NAVBAR -->
    <nav class="bg-white border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-extrabold text-blue-700">
                Gadget<span class="text-gray-900">Hub.</span>
            </h1>

   <div class="hidden md:flex gap-8 text-sm font-medium">
    <a href="#dashboard" class="hover:text-blue-700">Dashboard</a>
    <a href="#produk" class="hover:text-blue-700">Produk</a>
    <a href="#kategori" class="hover:text-blue-700">Kategori</a>
    <a href="#tentang" class="hover:text-blue-700">Tentang Kami</a>
</div>

         <div class="flex items-center gap-3">
    <a href="{{ route('cart.index') }}" class="text-xl">🛒</a>

    <a href="{{ route('admin.dashboard') }}"
       class="bg-gray-900 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-gray-700">
        Admin
    </a>

   <a href="{{ route('login') }}"
   class="bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">
    Login
</a>
</div>
    </nav>

    <!-- HERO -->
    <section id="dashboard" class="max-w-7xl mx-auto px-6 py-14 scroll-mt-24">
        <div class="bg-gradient-to-r from-blue-950 to-blue-700 rounded-3xl p-10 md:p-16 text-white flex flex-col md:flex-row items-center justify-between gap-10">
            <div class="max-w-xl">
                <span class="bg-blue-500/30 px-4 py-2 rounded-full text-sm">
                    Welcome to GadgetHub
                </span>

                <h2 class="text-4xl md:text-5xl font-extrabold mt-6 leading-tight">
                    Upgrade Your Tech, Upgrade Your Life.
                </h2>

                <p class="text-blue-100 mt-5 leading-relaxed">
                    Temukan berbagai gadget dan teknologi terbaru
                    dengan harga terbaik hanya di GadgetHub.
                </p>

                <a href="#produk" class="inline-block bg-white text-blue-900 px-7 py-3 rounded-xl mt-8 font-bold hover:bg-blue-100">
                    Belanja Sekarang →
                </a>
            </div>

            <div class="text-8xl md:text-9xl">
                💻
            </div>
        </div>
    </section>

  
<!-- KATEGORI -->
<section id="kategori" class="max-w-7xl mx-auto px-6 py-8 scroll-mt-24">
    <div class="flex justify-between items-center mb-7">
        <h2 class="text-2xl font-bold">Kategori Produk</h2>
        <a href="{{ route('products.index') }}"
           class="text-blue-700 text-sm font-semibold">
            Lihat Semua →
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        @forelse ($categories as $category)
            <a href="{{ route('products.index', ['category_id' => $category->id]) }}"
               class="bg-blue-50 p-7 rounded-2xl text-center shadow-sm hover:bg-blue-100 hover:shadow-md transition">
                <div class="text-4xl mb-3">
    @if (str_contains(strtolower($category->name), 'laptop'))
        💻
    @elseif (str_contains(strtolower($category->name), 'smartphone'))
        📱
    @elseif (str_contains(strtolower($category->name), 'aksesoris'))
        🎧
    @else
        🛍️
    @endif
</div>
                <h3 class="font-bold">{{ $category->name }}</h3>
            </a>
        @empty
            <div class="col-span-2 md:col-span-4 bg-white p-7 rounded-2xl text-center">
                <p class="text-gray-500">
                    Belum ada kategori produk.
                </p>
            </div>
        @endforelse
    </div>
</section>


  
<!-- PRODUK -->
<section id="produk" class="max-w-7xl mx-auto px-6 py-12 scroll-mt-24">
    <div class="flex justify-between items-center mb-7">
        <div>
            <h2 class="text-2xl font-bold">Produk Unggulan</h2>
            <p class="text-gray-500 mt-1">
                Pilihan gadget terbaik untuk kamu.
            </p>
        </div>

        <a href="{{ route('products.index') }}"
           class="text-blue-700 font-semibold text-sm">
            Lihat Semua →
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

        @forelse ($products as $product)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                <div class="bg-gray-100 h-44 flex items-center justify-center">
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <div class="text-7xl">📦</div>
                    @endif
                </div>

                <div class="p-4">
                    <p class="text-xs text-blue-700 font-semibold">
                        {{ $product->category->name ?? 'Umum' }}
                    </p>

                    <h3 class="font-bold mt-2">
                        {{ $product->name }}
                    </h3>

                    <p class="text-blue-700 font-extrabold mt-3">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="text-gray-500 text-xs mt-2">
                        Stok: {{ $product->stock }}
                    </p>

<form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf
    <button
        type="submit"
        class="w-full bg-blue-700 text-white py-2 rounded-lg mt-4 text-sm font-semibold hover:bg-blue-800">
        + Keranjang
    </button>
</form>

                </div>
            </div>

        @empty
            <div class="col-span-2 md:col-span-4 bg-white p-8 rounded-2xl text-center">
                <div class="text-5xl mb-3">📦</div>
                <h3 class="font-bold text-lg">
                    Belum Ada Produk
                </h3>
                <p class="text-gray-500 mt-2">
                    Produk yang ditambahkan melalui Admin akan tampil di sini.
                </p>
            </div>
        @endforelse

    </div>
</section>


    <!-- FOOTER -->
   <footer id="tentang" class="bg-gray-950 text-white mt-12 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-6 py-10 text-center">
            <h2 class="text-2xl font-extrabold">
                Gadget<span class="text-blue-500">Hub.</span>
            </h2>
            <p class="text-gray-400 mt-3">
                Your Trusted Technology Shopping Partner.
            </p>
            <p class="text-gray-500 text-sm mt-8">
                © 2026 GadgetHub. All Rights Reserved.
            </p>
        </div>
    </footer>
<script>
    const menuLinks = document.querySelectorAll('nav a[href^="#"]');

    menuLinks.forEach(link => {
        link.addEventListener('click', function () {
            menuLinks.forEach(item => {
                item.classList.remove('text-blue-700');
            });

            this.classList.add('text-blue-700');
        });
    });
</script>
</body>
</html>
