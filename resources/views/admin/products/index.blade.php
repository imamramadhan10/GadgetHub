
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Produk - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-950 text-white px-8 py-5">
        <h1 class="text-2xl font-bold">
            Gadget<span class="text-blue-500">Hub.</span>
            <span class="text-sm font-normal text-gray-400">Admin Panel</span>
        </h1>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

      <div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-3xl font-bold">Kelola Produk</h2>
        <p class="text-gray-500 mt-2">Daftar produk GadgetHub</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('admin.orders.index') }}"
           class="bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700">
            Daftar Pesanan
        </a>

        <a href="{{ route('admin.products.create') }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
            + Tambah Produk
        </a>
    </div>
</div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr class="border-t">
                            <td class="p-4 font-semibold">{{ $product->name }}</td>
                            <td class="p-4">{{ $product->category->name ?? '-' }}</td>
                            <td class="p-4">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="p-4">{{ $product->stock }}</td>
                            <td class="p-4">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-blue-600 mr-3">Edit</a>

                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                            class="text-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
