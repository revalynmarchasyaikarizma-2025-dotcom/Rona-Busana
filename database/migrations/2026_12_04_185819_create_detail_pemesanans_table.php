<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pemesanans', function (Blueprint $table) {
            $table->id();

            // Hubungan dengan pemesanan
            $table->foreignId('pemesanan_id')
                ->constrained('pemesanans')
                ->cascadeOnDelete();

            // Hubungan dengan pakaian
            $table->foreignId('pakaian_id')
                ->constrained('pakaians')
                ->restrictOnDelete();

            $table->unsignedInteger('jumlah');

            // Harga disimpan sesuai harga saat transaksi
            $table->decimal('harga_sewa', 12, 2);

            $table->timestamps();

            // Satu jenis pakaian cukup satu baris per pesanan
            $table->unique(['pemesanan_id', 'pakaian_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pemesanans');
    }
};
