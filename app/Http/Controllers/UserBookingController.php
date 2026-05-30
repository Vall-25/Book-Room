<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBookingController extends Controller
{
    // 1. Fungsi saat tombol "Lanjut ke Pembayaran" ditekan
    public function checkout(Request $request, $id)
    {
        $room = RoomType::findOrFail($id);

        // Catat data booking sementara ke database dengan status 'pending'
        $booking = new Booking();
        $booking->user_id = Auth::id(); // Mengambil ID user yang sedang login
        $booking->room_type_id = $room->id;
        $booking->check_in = $request->check_in;
        $booking->check_out = $request->check_out;
        $booking->total_price = $room->price_per_night; // Sederhananya dihitung 1 malam dulu
        $booking->status = 'pending';
        $booking->save();

        return view('payment', compact('booking', 'room'));
    }

    // 2. Fungsi simulasi ketika tombol "Bayar Sekarang" ditekan
    public function pay($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        $booking->status = 'paid'; // Ubah status jadi lunas
        $booking->save();

        return redirect('/')->with('success', 'Pembayaran sukses! Kamar Anda telah dipesan.');
    }
}