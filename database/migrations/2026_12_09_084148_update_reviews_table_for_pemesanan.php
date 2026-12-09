<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign('reviews_rental_id_fkey');
            $table->dropUnique('reviews_rental_id_key');
            $table->dropColumn('rental_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('pemesanan_id')
                ->unique()
                ->after('id');
        });

        DB::statement("
            ALTER TABLE reviews
            ADD CONSTRAINT reviews_pemesanan_id_fkey
            FOREIGN KEY (pemesanan_id)
            REFERENCES pemesanans(id)
            ON DELETE CASCADE
        ");
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign('reviews_pemesanan_id_fkey');
            $table->dropUnique(['pemesanan_id']);
            $table->dropColumn('pemesanan_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('rental_id')->unique();
        });

        DB::statement("
            ALTER TABLE reviews
            ADD CONSTRAINT reviews_rental_id_fkey
            FOREIGN KEY (rental_id)
            REFERENCES rentals(id)
            ON DELETE CASCADE
        ");
    }
};
