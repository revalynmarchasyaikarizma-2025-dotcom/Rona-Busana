<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('serah_terimas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')
                ->unique()
                ->constrained('pemesanans')
                ->cascadeOnDelete();

            $table->foreignId('vendor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('tanggal_serah_terima');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terimas');
    }
};
