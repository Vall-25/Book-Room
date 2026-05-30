<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kamar - {{ $room->name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md overflow-hidden p-8">
        <a href="/" class="text-blue-600 hover:underline mb-6 block">&larr; Kembali ke Daftar Kamar</a>
        
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $room->name }}</h1>
        <p class="text-2xl font-semibold text-blue-600 mb-6">Rp {{ number_format($room->price_per_night, 0, ',', '.') }} <span class="text-sm font-normal text-gray-500">/ malam</span></p>
        
        <div class="border-t border-b border-gray-100 py-4 mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Deskripsi & Fasilitas:</h3>
            <p class="text-gray-600">{{ $room->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
            <p class="mt-4 text-sm text-gray-500">👥 Maksimal: <strong>{{ $room->capacity }} Orang</strong></p>
        </div>

        <div class="bg-gray-50 p-6 rounded-lg border">
            <h3 class="font-bold text-lg text-gray-800 mb-4">Formulir Pemesanan</h3>
            
            <form action="/room/{{ $room->id }}/checkout" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Check-in:</label>
                        <input type="date" name="check_in" required class="mt-1 block w-full border p-2 rounded bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Check-out:</label>
                        <input type="date" name="check_out" required class="mt-1 block w-full border p-2 rounded bg-white">
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded hover:bg-green-700 transition shadow">
                    Lanjut ke Pembayaran
                </button>
            </form>
        </div>
    </div>
</body>
</html>