<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Menampilkan semua kamar di halaman depan
    public function index()
    {
        $rooms = RoomType::all();
        return view('welcome', compact('rooms'));
    }

    // MENAMBAHKAN INI: Menampilkan halaman detail kamar
    public function show($id)
    {
        $room = RoomType::findOrFail($id);
        return view('room-detail', compact('room'));
    }
}