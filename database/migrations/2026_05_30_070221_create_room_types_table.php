<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('room_types', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Contoh: Deluxe Room
        $table->text('description')->nullable(); // Fasilitas/Deskripsi
        $table->decimal('price_per_night', 10, 2); // Harga per malam
        $table->integer('capacity'); // Maksimal jumlah tamu
        $table->string('image')->nullable(); // Untuk menyimpan nama file foto kamar
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
