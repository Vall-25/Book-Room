<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Pembayaran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-6 mt-12 text-center">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Simulasi Invoice Pembayaran</h1>
        <p class="text-sm text-gray-500 mb-6">ID Transaksi: #{{ $booking->id }}</p>

        <div class="bg-gray-50 p-4 rounded-lg text-left space-y-2 mb-6 border">
            <p class="text-sm text-gray-600">Kamar: <span class="font-semibold text-gray-800">{{ $room->name }}</span></p>
            <p class="text-sm text-gray-600">Check-in: <span class="font-semibold text-gray-800">{{ $booking->check_in }}</span></p>
            <p class="text-sm text-gray-600">Check-out: <span class="font-semibold text-gray-800">{{ $booking->check_out }}</span></p>
            <hr class="border-gray-200 my-2">
            <p class="text-lg font-bold text-gray-800 flex justify-between">
                <span>Total Bayar:</span>
                <span class="text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </p>
        </div>

        <form action="/booking/{{ $booking->id }}/pay" method="POST">
            @csrf
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 shadow">
                Bayar Sekarang (Simulasi)
            </button>
        </form>
    </div>
</body>
</html> 