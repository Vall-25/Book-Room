<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\Booking; // Memastikan model Booking ter-import
use Illuminate\Http\Request;

class AdminRoomController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data kamar untuk form CRUD Anda
        $roomTypes = RoomType::all();

        // 2. Ambil semua data booking dari user, diurutkan dari yang terbaru
        $bookings = Booking::with(['user', 'roomType'])->latest()->get();

        // 3. Kirim kedua data tersebut ke view dashboard admin
        return view('admin.dashboard', compact('roomTypes', 'bookings'));
    }

    public function store(Request $request)
    {
        // Validasi data input, termasuk file gambar harus bertipe foto
        $request->validate([
            'name' => 'required',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Maksimal 2MB
        ]);

        $room = new RoomType();
        $room->name = $request->name;
        $room->description = $request->description;
        $room->price_per_night = $request->price_per_night;
        $room->capacity = $request->capacity;

        // Proses pemindahan file gambar jika admin mengunggah foto
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();  
            // Foto akan tersimpan otomatis di folder: public/images/
            $request->image->move(public_path('images'), $imageName);
            $room->image = $imageName; // Simpan nama filenya ke database
        }

        $room->save();

        return redirect()->back()->with('success', 'Kamar berhasil ditambahkan bersama foto!');
    }

    public function edit($id)
    {
        $room = RoomType::findOrFail($id);
        return view('admin.edit-room', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $room = RoomType::findOrFail($id);
        $room->name = $request->name;
        $room->description = $request->description;
        $room->price_per_night = $request->price_per_night;
        $room->capacity = $request->capacity;

        // Jika admin mengunggah foto baru, ganti foto yang lama
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $room->image = $imageName;
        }

        $room->save();

        return redirect('/admin/dashboard')->with('success', 'Kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $room = RoomType::findOrFail($id);
        $room->delete();

        return redirect()->back()->with('success', 'Kamar berhasil dihapus!');
    }

    // 🔴 BARU: Fungsi untuk menghapus riwayat booking dari sisi Admin
    public function destroyBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->back()->with('success', 'Riwayat booking berhasil dihapus oleh Admin!');
    }
}