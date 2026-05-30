<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking - Selamat Datang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white shadow-md p-4 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/home" class="text-2xl font-bold text-blue-600">Ontel Hotel</a>
            
            <div class="space-x-4 flex items-center">
                @auth
                    <span class="text-gray-600 text-sm font-medium">👤 Halo, {{ Auth::user()->name }}</span>
                    
                    @if(Auth::user()->role === 'admin')
                        <a href="/admin/dashboard" class="text-blue-600 hover:underline text-sm font-semibold">Dashboard Admin</a>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold ml-2 cursor-pointer border border-red-200 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="/login" class="text-gray-600 hover:text-blue-600 text-sm font-semibold transition">
                        Sign In / Login
                    </a>
                    <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 text-sm font-semibold transition">
                        Register / Sign Up
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="bg-blue-900 text-white py-16 text-center">
        <h1 class="text-4xl font-extrabold mb-4">Temukan Kamar Terbaik untuk Istirahat Anda</h1>
        <p class="text-blue-200">Booking mudah, cepat, dan aman.</p>
    </header>

    <main class="max-w-6xl mx-auto my-12 px-4">
        <h2 class="text-2xl font-bold mb-6 text-gray-700">Pilihan Tipe Kamar</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($rooms as $room)
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col justify-between">
                    
                    <div class="h-48 w-full bg-gray-200 flex items-center justify-center overflow-hidden border-b">
                        @if($room->image)
                            <img src="{{ asset('images/' . $room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center text-gray-400">
                                <span class="block text-3xl">🛏️</span>
                                <span class="text-xs italic">No Image Available</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 flex-grow">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $room->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($room->description, 100) }}</p>
                        <div class="text-sm text-gray-500 space-y-1">
                            <p>👥 Kapasitas: <span class="font-semibold">{{ $room->capacity }} Orang</span></p>
                        </div>
                    </div>

                    <div class="p-6 bg-gray-50 border-t flex items-center justify-between">
                        <div>
                            <span class="text-xs text-gray-400 block">Harga / malam</span>
                            <span class="text-lg font-bold text-blue-600">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                        </div>
                        <a href="/room/{{ $room->id }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-semibold shadow hover:bg-blue-700">Detail & Book</a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500">
                    Belum ada kamar yang tersedia. Silakan isi lewat <a href="/admin/dashboard" class="text-blue-600 underline">Dashboard Admin</a>.
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>