
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - GadgetHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow p-5">
        <div class="max-w-6xl mx-auto flex justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-700">
                GadgetHub
            </a>
            <a href="{{ route('products.index') }}" class="text-blue-700">
                Lanjut Belanja
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @php
            $total = 0;
        @endphp

        @forelse ($cart as $id => $item)
            @php
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            @endphp

            <div class="bg-white rounded-xl p-5 mb-4 flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-bold text-lg">{{ $item['name'] }}</h2>
                    <p class="text-gray-500">
                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </p>
                    <p>Jumlah: {{ $item['quantity'] }}</p>
                    <p class="font-semibold text-blue-700">
                        Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}
                    </p>
                </div>

                <form action="{{ route('cart.remove', $id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                   <a href="{{ route('checkout') }}"
   class="inline-block bg-blue-700 text-white px-6 py-3 rounded-lg mt-4">
    Checkout
</a>
                </form>
            </div>
        @empty
            <div class="bg-white p-10 rounded-xl text-center">
                <div class="text-5xl mb-3">🛒</div>
                <h2 class="text-xl font-bold">Keranjang Masih Kosong</h2>
                <p class="text-gray-500 mt-2">
                    Silakan pilih produk yang ingin dibeli.
                </p>
                <a href="{{ route('products.index') }}"
                   class="inline-block bg-blue-700 text-white px-5 py-3 rounded-lg mt-5">
                    Mulai Belanja
                </a>
            </div>
        @endforelse

        @if (count($cart) > 0)
            <div class="bg-white rounded-xl p-6 mt-6 text-right">
                <h2 class="text-xl font-bold">
                    Total: Rp {{ number_format($total, 0, ',', '.') }}
                </h2>
                <button class="bg-blue-700 text-white px-6 py-3 rounded-lg mt-4">
                    Checkout
                </button>
            </div>
        @endif
    </main>

</body>
</html>
