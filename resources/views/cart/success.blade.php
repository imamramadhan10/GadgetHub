
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">

    <div class="bg-white max-w-lg w-full rounded-2xl shadow p-8 text-center">

        <div class="text-6xl mb-4">✅</div>

        <h1 class="text-3xl font-bold text-green-600">
            Pesanan Berhasil!
        </h1>

        <p class="text-gray-500 mt-3">
            Terima kasih sudah berbelanja di GadgetHub.
        </p>

        <div class="bg-gray-100 rounded-xl p-5 mt-6 text-left">
            <p class="text-gray-500 text-sm">Nomor Pesanan</p>
            <h2 class="font-bold text-xl">{{ $order->order_number }}</h2>

            <p class="text-gray-500 text-sm mt-4">Nama Pembeli</p>
            <p class="font-semibold">{{ $order->customer_name }}</p>

            <p class="text-gray-500 text-sm mt-4">Total Pembayaran</p>
            <p class="font-bold text-blue-700 text-xl">
                Rp {{ number_format($order->total, 0, ',', '.') }}
            </p>

            <p class="text-gray-500 text-sm mt-4">Status Pesanan</p>
            <p class="font-semibold">{{ $order->status }}</p>
        </div>

        <a href="{{ route('home') }}"
           class="block bg-blue-700 text-white py-3 rounded-lg mt-6 font-semibold">
            Kembali ke Beranda
        </a>

    </div>

</body>
</html>
