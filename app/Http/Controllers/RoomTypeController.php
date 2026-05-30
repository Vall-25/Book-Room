<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    /**
     * Tampilkan semua daftar tipe kamar (Read)
     */
    public function index()
    {
        $roomTypes = RoomType::all();
        
        return response()->json([
            'status' => 'success',
            'data' => $roomTypes
        ], 200);
    }

    /**
     * Simpan tipe kamar baru ke database (Create)
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
        ]);

        // 2. Simpan ke Database
        $roomType = RoomType::create($validated);

        // 3. Beri Respon Sukses
        return response()->json([
            'status' => 'success',
            'message' => 'Tipe kamar berhasil ditambahkan!',
            'data' => $roomType
        ], 21);
    }
}