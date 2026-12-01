
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

   <nav class="bg-gray-950 text-white px-8 py-5 flex justify-between items-center">
    <h1 class="text-2xl font-bold">
        Gadget<span class="text-blue-500">Hub.</span>
        <span class="text-sm font-normal text-gray-400">Admin Dashboard</span>
    </h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-semibold">
            Logout
        </button>
    </form>
</nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <h2 class="text-3xl font-bold">Dashboard Admin</h2>
        <p class="text-gray-500 mt-2 mb-8">
            Selamat datang di panel pengelolaan GadgetHub.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-7 rounded-2xl shadow-sm">
                <p class="text-gray-500">Total Produk</p>
                <h3 class="text-4xl font-bold text-blue-600 mt-3">
                    {{ $totalProducts }}
                </h3>
            </div>

            <div class="bg-white p-7 rounded-2xl shadow-sm">
                <p class="text-gray-500">Total Kategori</p>
                <h3 class="text-4xl font-bold text-green-600 mt-3">
                    {{ $totalCategories }}
                </h3>
            </div>

            <div class="bg-white p-7 rounded-2xl shadow-sm">
                <p class="text-gray-500">Total Pesanan</p>
                <h3 class="text-4xl font-bold text-purple-600 mt-3">
                    {{ $totalOrders }}
                </h3>
            </div>

        </div>

        <h3 class="text-xl font-bold mt-10 mb-5">Menu Pengelolaan</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('admin.products.index') }}"
               class="bg-blue-600 text-white p-7 rounded-2xl hover:bg-blue-700">
                <h4 class="text-xl font-bold">Kelola Produk</h4>
                <p class="mt-2 text-blue-100">Tambah, edit, dan hapus produk.</p>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="bg-green-600 text-white p-7 rounded-2xl hover:bg-green-700">
                <h4 class="text-xl font-bold">Kelola Kategori</h4>
                <p class="mt-2 text-green-100">Atur kategori produk.</p>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="bg-purple-600 text-white p-7 rounded-2xl hover:bg-purple-700">
                <h4 class="text-xl font-bold">Daftar Pesanan</h4>
                <p class="mt-2 text-purple-100">Lihat pesanan pelanggan.</p>
            </a>

        </div>

        <div class="mt-10">
            <a href="/"
               class="text-blue-600 font-semibold hover:underline">
                ← Kembali ke Beranda GadgetHub
            </a>
        </div>

    </main>

</body>
</html>
