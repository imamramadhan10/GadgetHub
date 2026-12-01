
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-950 text-white p-5">
        <div class="max-w-5xl mx-auto text-2xl font-bold">
            Gadget<span class="text-blue-500">Hub.</span>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-2xl shadow-sm p-8">
            <h1 class="text-3xl font-bold mb-6">Checkout</h1>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="customer_name"
                           value="{{ old('customer_name') }}"
                           class="w-full border rounded-lg p-3"
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Nomor HP</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           class="w-full border rounded-lg p-3"
                           placeholder="Masukkan nomor HP" required>
                </div>

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Alamat Lengkap</label>
                    <textarea name="address"
                              class="w-full border rounded-lg p-3"
                              rows="4"
                              placeholder="Masukkan alamat pengiriman"
                              required>{{ old('address') }}</textarea>
                </div>
<!-- METODE PEMBAYARAN -->
<div class="mb-6">
    <label class="block font-semibold mb-3">
        Metode Pembayaran
    </label>

    <div class="space-y-3">

        <label class="flex items-center gap-3 border rounded-xl p-4 cursor-pointer hover:bg-blue-50">
            <input type="radio" name="payment_method"
                   value="Transfer Bank"
                   {{ old('payment_method') == 'Transfer Bank' ? 'checked' : '' }}
                   required>
            <div>
                <span class="font-semibold">🏦 Transfer Bank</span>
                <p class="text-sm text-gray-500">Simulasi pembayaran melalui bank</p>
            </div>
        </label>

        <label class="flex items-center gap-3 border rounded-xl p-4 cursor-pointer hover:bg-blue-50">
            <input type="radio" name="payment_method"
                   value="E-Wallet"
                   {{ old('payment_method') == 'E-Wallet' ? 'checked' : '' }}>
            <div>
                <span class="font-semibold">📱 E-Wallet</span>
                <p class="text-sm text-gray-500">Simulasi pembayaran dompet digital</p>
            </div>
        </label>

        <label class="flex items-center gap-3 border rounded-xl p-4 cursor-pointer hover:bg-blue-50">
            <input type="radio" name="payment_method"
                   value="COD"
                   {{ old('payment_method') == 'COD' ? 'checked' : '' }}>
            <div>
                <span class="font-semibold">🚚 COD</span>
                <p class="text-sm text-gray-500">Bayar ketika barang diterima</p>
            </div>
        </label>

    </div>
</div>
                <div class="border-t pt-5 mt-6">
                    <h2 class="font-bold text-lg mb-3">Ringkasan Pesanan</h2>

                    @php
                        $total = 0;
                    @endphp

                    @foreach ($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <div class="flex justify-between mb-2">
                            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="flex justify-between font-bold text-xl mt-5">
                        <span>Total</span>
                        <span class="text-blue-700">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-lg mt-7">
                    Buat Pesanan
                </button>

                <a href="{{ route('cart.index') }}"
                   class="block text-center text-gray-500 mt-4">
                    Kembali ke Keranjang
                </a>
            </form>
        </div>
    </main>

</body>
</html>
