
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-950 text-white px-8 py-5">
        <h1 class="text-2xl font-bold">
            Gadget<span class="text-blue-500">Hub.</span>
            <span class="text-sm font-normal text-gray-400">Admin Panel</span>
        </h1>
    </nav>

    <main class="max-w-2xl mx-auto px-6 py-10">

        <h2 class="text-3xl font-bold mb-2">Tambah Kategori</h2>
        <p class="text-gray-500 mb-8">Tambahkan kategori produk baru.</p>

        <form action="{{ route('admin.categories.store') }}"
              method="POST"
              class="bg-white p-8 rounded-xl shadow-sm space-y-5">

            @csrf

            <div>
                <label class="block font-semibold mb-2">Nama Kategori</label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Smartphone"
                       class="w-full border rounded-lg p-3" required>

                @error('name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="description" rows="4"
                          placeholder="Deskripsi kategori..."
                          class="w-full border rounded-lg p-3">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Simpan Kategori
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="bg-gray-200 px-6 py-3 rounded-lg">
                    Kembali
                </a>
            </div>

        </form>

    </main>

</body>
</html>
