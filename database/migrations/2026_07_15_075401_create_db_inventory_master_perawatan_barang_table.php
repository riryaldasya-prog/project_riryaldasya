<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('db_inventory_master_perawatan_barang', function (Blueprint $table) {
            $table->id('id_perawatan'); // <- CUKUP INI SAJA
            $table->unsignedBigInteger('id_barang'); // <- Harus sama dengan tipe di tabel barang
            $table->string('id_teknis', 20)->nullable();
            $table->date('tanggal_perawatan');
            $table->string('jenis_perawatan', 50);
            $table->text('keluhan')->nullable();
            $table->text('tindakan')->nullable();
            $table->decimal('biaya', 15, 2)->nullable();
            $table->enum('hasil', ['Berhasil', 'Tidak Berhasil'])->nullable();
            $table->date('jadwal_berikutnya')->nullable();
            $table->string('nama_ruang', 100)->nullable();
            $table->string('dokumentasi_sebelum', 255)->nullable();
            $table->string('dokumentasi_sesudah', 255)->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('id_barang')
                  ->references('id_barang')
                  ->on('db_inventory_master_barang')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('db_inventory_master_perawatan_barang');
    }
};