
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-950 text-white p-5">
        <div class="max-w-3xl mx-auto text-2xl font-bold">
            Gadget<span class="text-blue-500">Hub.</span>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-2xl shadow-sm p-8">

            <h1 class="text-3xl font-bold mb-2">Pembayaran</h1>
            <p class="text-gray-500 mb-6">
                Selesaikan proses pembayaran pesanan Anda.
            </p>

            <div class="bg-blue-50 rounded-xl p-5 mb-6">
                <p class="text-sm text-gray-500">Nomor Pesanan</p>
                <p class="font-bold text-lg">{{ $order->order_number }}</p>

                <div class="border-t border-blue-200 my-4"></div>

                <p class="text-sm text-gray-500">Total Pembayaran</p>
                <p class="text-3xl font-extrabold text-blue-700">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </p>
            </div>

            <h2 class="font-bold text-lg mb-3">Metode Pembayaran</h2>

            <div class="border rounded-xl p-5 mb-6">
                <p class="font-bold text-lg">
                    {{ $order->payment_method }}
                </p>

                @if ($order->payment_method == 'Transfer Bank')
                    <p class="text-gray-600 mt-3">
                        Silakan lakukan simulasi transfer melalui rekening berikut:
                    </p>
                    <div class="bg-gray-100 rounded-lg p-4 mt-3">
                        <p class="font-semibold">Bank BCA (Simulasi)</p>
                        <p>Nomor Rekening: 1234567890</p>
                        <p>Atas Nama: GadgetHub</p>
                    </div>

                @elseif ($order->payment_method == 'E-Wallet')
                    <p class="text-gray-600 mt-3">
                        Silakan pilih simulasi pembayaran melalui dompet digital.
                    </p>
                    <div class="bg-gray-100 rounded-lg p-4 mt-3">
                        <p class="font-semibold">E-Wallet (Simulasi)</p>
                        <p>Nomor Tujuan: 081234567890</p>
                        <p>Atas Nama: GadgetHub</p>
                    </div>

                @else
                    <p class="text-gray-600 mt-3">
                        Anda memilih pembayaran COD (Cash On Delivery).
                        Pembayaran dilakukan ketika barang diterima.
                    </p>
                @endif
            </div>

            <div class="bg-yellow-50 text-yellow-800 p-4 rounded-xl mb-6 text-sm">
                <strong>Informasi:</strong>
                Ini adalah halaman pembayaran simulasi.
                Tidak ada transaksi uang sungguhan yang dilakukan.
            </div>

            <form action="{{ route('payment.confirm', $order->order_number) }}"
                  method="POST">
                @csrf

                <button type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-lg">
                    @if ($order->payment_method == 'COD')
                        Konfirmasi Pesanan COD
                    @else
                        Konfirmasi Pembayaran Simulasi
                    @endif
                </button>
            </form>

            <a href="{{ route('home') }}"
               class="block text-center text-gray-500 mt-5">
                Kembali ke Beranda
            </a>

        </div>
    </main>

</body>
</html>
