<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - {{ $room->name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-xl mx-auto bg-white rounded-lg shadow-md p-8 mt-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">✏️ Edit Data Kamar</h1>
            <a href="/admin/dashboard" class="text-sm text-blue-600 hover:underline">&larr; Kembali</a>
        </div>

        <form action="/admin/room/{{ $room->id }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT') <div>
                <label class="block text-sm font-medium text-gray-700">Nama Tipe Kamar</label>
                <input type="text" name="name" value="{{ $room->name }}" required class="mt-1 block w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="description" rows="3" class="mt-1 block w-full border p-2 rounded">{{ $room->description }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga / Malam (Rp)</label>
                    <input type="number" name="price_per_night" value="{{ $room->price_per_night }}" required class="mt-1 block w-full border p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" value="{{ $room->capacity }}" required class="mt-1 block w-full border p-2 rounded">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Kamar (Biarkan kosong jika tidak diganti)</label>
                @if($room->image)
                    <img src="{{ asset('images/' . $room->image) }}" class="w-24 h-16 object-cover rounded mb-2 border shadow-sm">
                @endif
                <input type="file" name="image" class="block w-full text-sm text-gray-500">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded hover:bg-blue-700 transition shadow">
                Simpan Perubahan
            </button>
        </form>
    </div>
</body>
</html>