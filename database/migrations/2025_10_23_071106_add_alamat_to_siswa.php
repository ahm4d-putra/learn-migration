<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //Perintah untuk MENAMBAHKAN kolom
        Schema::table('siswa', function (Blueprint $table) {
            $table->text('alamat')->after('kelas')->nullable();
        });
    }

    public function down(): void
    {
        //Perintah untuk MENGHAPUS kolom (jika di rollback)
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn('alamat');
        });
    }
};