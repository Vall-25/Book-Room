<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Ontel Hotel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white shadow-md sticky top-0 z-50 p-4 border-b">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="/home" class="text-2xl font-bold text-blue-600">Ontel Hotel <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full ml-1 font-semibold">Admin</span></a>
                <div class="space-x-4 hidden md:flex font-medium">
                    <a href="#crud-kamar" class="text-gray-600 hover:text-blue-600 transition">⚙️ Manajemen Kamar</a>
                    <a href="#riwayat-pesanan" class="text-gray-600 hover:text-blue-600 transition">📋 Riwayat Pesanan</a>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 bg-gray-100 px-3 py-2 rounded-lg border">👤 {{ Auth::user()->name }}</span>
                
                <a href="/register" target="_blank" class="bg-blue-50 text-blue-600 border border-blue-200 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-100 transition shadow-sm">
                    ➕ Register Customer
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-50 text-red-600 border border-red-200 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-100 transition shadow-sm cursor-pointer">
                        🚪 Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto my-10 px-4 space-y-12">

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <section id="crud-kamar" class="grid grid-cols-1 lg:grid-cols-3 gap-8 scroll-mt-20">
            
            <div class="bg-white p-6 rounded-xl shadow-md border">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">➕ Tambah Tipe Kamar</h2>
                <form action="/admin/room" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Nama Tipe Kamar:</label>
                        <input type="text" name="name" required placeholder="Contoh: Deluxe King Room" class="mt-1 block w-full border border-gray-300 p-2 rounded-lg bg-white shadow-sm focus:ring focus:ring-blue-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Deskripsi Kamar:</label>
                        <textarea name="description" placeholder="Fasilitas AC, Free WiFi, TV..." rows="3" class="mt-1 block w-full border border-gray-300 p-2 rounded-lg bg-white shadow-sm focus:ring focus:ring-blue-200"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Harga / Malam:</label>
                            <input type="number" name="price_per_night" required placeholder="500000" class="mt-1 block w-full border border-gray-300 p-2 rounded-lg bg-white shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Kapasitas (Orang):</label>
                            <input type="number" name="capacity" required placeholder="2" class="mt-1 block w-full border border-gray-300 p-2 rounded-lg bg-white shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Foto Kamar:</label>
                        <input type="file" name="image" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-lg hover:bg-blue-700 transition shadow">
                        Simpan Kamar
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md border lg:col-span-2">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">🛏️ Etalase Data Kamar Anda</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b text-gray-700 uppercase text-xs font-bold">
                                <th class="p-3">Foto</th>
                                <th class="p-3">Nama Kamar</th>
                                <th class="p-3">Kapasitas</th>
                                <th class="p-3">Harga / Malam</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($roomTypes as $room)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-3">
                                        @if($room->image)
                                            <img src="{{ asset('images/' . $room->image) }}" class="w-16 h-12 object-cover rounded shadow-sm border">
                                        @else
                                            <span class="text-xs italic text-gray-400">No Image</span>
                                        @endif
                                    </td>
                                    <td class="p-3 font-semibold text-gray-900">{{ $room->name }}</td>
                                    <td class="p-3 text-sm text-gray-600">{{ $room->capacity }} Orang</td>
                                    <td class="p-3 text-sm font-bold text-blue-600">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                                    <td class="p-3 text-center space-x-1">
                                        <a href="/admin/room/{{ $room->id }}/edit" class="bg-amber-50 text-amber-700 border border-amber-300 px-3 py-1 rounded-md text-xs font-semibold hover:bg-amber-100 transition">
                                            Edit
                                        </a>
                                        <form action="/admin/room/{{ $room->id }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 text-red-600 border border-red-200 px-3 py-1 rounded-md text-xs font-semibold hover:bg-red-100 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-gray-400 italic">Belum ada data kamar. Gunakan form di sebelah kiri untuk menambah data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section id="riwayat-pesanan" class="bg-white p-6 rounded-xl shadow-md border scroll-mt-20">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">📋 Daftar Riwayat Pesanan Kamar oleh User</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b text-gray-700 uppercase text-xs font-bold">
                            <th class="p-3">ID Booking</th>
                            <th class="p-3">Nama Tamu</th>
                            <th class="p-3">Foto Kamar</th>
                            <th class="p-3">Tipe Kamar</th>
                            <th class="p-3">Check In</th>
                            <th class="p-3">Check Out</th>
                            <th class="p-3">Total Harga</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-center">Aksi</th> </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($bookings as $booking)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 text-sm font-bold text-gray-500">#{{ $booking->id }}</td>
                                <td class="p-3 text-sm font-medium text-gray-900">{{ $booking->user->name ?? 'Tamu Umum' }}</td>
                                <td class="p-3">
                                    @if($booking->roomType && $booking->roomType->image)
                                        <img src="{{ asset('images/' . $booking->roomType->image) }}" class="w-16 h-12 object-cover rounded border shadow-sm">
                                    @else
                                        <span class="text-xs text-gray-400 italic">No Image</span>
                                    @endif
                                </td>
                                <td class="p-3 text-sm text-gray-800">{{ $booking->roomType->name ?? 'Kamar Dihapus' }}</td>
                                <td class="p-3 text-sm text-gray-600">{{ $booking->check_in }}</td>
                                <td class="p-3 text-sm text-gray-600">{{ $booking->check_out }}</td>
                                <td class="p-3 text-sm font-bold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="p-3 text-sm">
                                    @if($booking->status == 'paid')
                                        <span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            🟢 Terbayar / Lunas
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            🟡 Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center"> <form action="/admin/booking/{{ $booking->id }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat booking ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 border border-red-200 px-3 py-1 rounded-md text-xs font-semibold hover:bg-red-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-6 text-center text-gray-400 italic">Belum ada riwayat pemesanan masuk saat ini.</td> </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

</body>
</html>