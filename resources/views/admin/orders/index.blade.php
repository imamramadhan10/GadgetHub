
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-gray-950 text-white px-8 py-5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">
                Gadget<span class="text-blue-500">Hub.</span>
            </h1>
            <a href="/admin/products" class="text-gray-300 hover:text-white">
                Kembali ke Admin
            </a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-3xl font-bold mb-2">Daftar Pesanan</h1>
        <p class="text-gray-500 mb-8">Kelola pesanan pelanggan GadgetHub.</p>

        <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Nomor Pesanan</th>
                        <th class="p-4">Nama Pembeli</th>
                        <th class="p-4">Telepon</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-t">
                            <td class="p-4">{{ $loop->iteration }}</td>
                            <td class="p-4 font-semibold">{{ $order->order_number }}</td>
                            <td class="p-4">{{ $order->customer_name }}</td>
                            <td class="p-4">{{ $order->phone }}</td>
                            <td class="p-4">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
