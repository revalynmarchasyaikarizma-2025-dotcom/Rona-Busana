
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pakaians', function (Blueprint $table) {
            $table->foreignId('kategori_pakaian_id')
                ->nullable()
                ->constrained('kategori_pakaians')
                ->nullOnDelete();

            $table->string('nama_pakaian', 150);
            $table->text('deskripsi')->nullable();
            $table->string('ukuran', 50)->nullable();
            $table->decimal('harga_sewa', 12, 2)->default(0);
            $table->unsignedInteger('stok')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('pakaians', function (Blueprint $table) {
            $table->dropForeign(['kategori_pakaian_id']);
            $table->dropColumn([
                'kategori_pakaian_id',
                'nama_pakaian',
                'deskripsi',
                'ukuran',
                'harga_sewa',
                'stok',
            ]);
        });
    }
};
