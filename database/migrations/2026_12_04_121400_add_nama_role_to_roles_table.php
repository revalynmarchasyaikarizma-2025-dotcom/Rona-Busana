
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('roles', 'nama_role')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('nama_role', 50)->unique();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus nama_role agar data role yang sudah ada tetap aman.
    }
};
