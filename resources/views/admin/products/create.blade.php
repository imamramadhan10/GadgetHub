
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-950 text-white px-8 py-5">
        <h1 class="text-2xl font-bold">
            Gadget<span class="text-blue-500">Hub.</span>
            <span class="text-sm font-normal text-gray-400">Admin Panel</span>
        </h1>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h2 class="text-3xl font-bold">Tambah Produk</h2>
            <p class="text-gray-500 mt-2">Masukkan informasi produk baru.</p>
        </div>

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white p-8 rounded-xl shadow-sm space-y-5">

            @csrf

            <div>
                <label class="block font-semibold mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-lg p-3"
                       placeholder="Contoh: Samsung Galaxy A56" required>
                @error('name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Kategori</label>
                <select name="category_id" class="w-full border rounded-lg p-3" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="description" rows="4"
                          class="w-full border rounded-lg p-3"
                          placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-2">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}"
                       class="w-full border rounded-lg p-3"
                       min="0" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}"
                       class="w-full border rounded-lg p-3"
                       min="0" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Gambar Produk</label>
                <input type="file" name="image"
                       accept="image/*"
                       class="w-full border rounded-lg p-3">
                <p class="text-gray-500 text-xs mt-1">Maksimal ukuran gambar 2 MB.</p>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Simpan Produk
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="bg-gray-200 px-6 py-3 rounded-lg">
                    Kembali
                </a>
            </div>

        </form>

    </main>

</body>
</html>
