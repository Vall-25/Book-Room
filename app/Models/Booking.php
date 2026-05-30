<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    // Mengizinkan semua kolom diisi data
    protected $guarded = [];

    /**
     * Hubungan Relasi: Booking ini dimiliki oleh siapa (User)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hubungan Relasi: Booking ini memesan kamar apa (RoomType)
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }
}