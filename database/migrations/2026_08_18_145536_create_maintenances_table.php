<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id('id_perawatan');

            // Relasi ke tabel items (primary key custom: id_barang)
            $table->unsignedBigInteger('id_barang');
            $table->foreign('id_barang')
                ->references('id_barang')->on('db_inventory_master_barang')
                ->onDelete('cascade');

            // Relasi ke teknisi/PIC yang menangani perawatan (opsional, sesuaikan tabelnya)
            $table->unsignedBigInteger('id_teknis')->nullable();

            $table->date('tanggal_perawatan');
            $table->string('jenis_perawatan'); // mis: rutin, perbaikan, kalibrasi
            $table->text('keluhan')->nullable();
            $table->text('tindakan')->nullable();
            $table->decimal('biaya', 12, 2)->nullable();
            $table->string('hasil')->nullable(); // mis: selesai, pending, gagal
            $table->date('jadwal_berikutnya')->nullable();
            $table->string('nama_ruang')->nullable();

            // Path/nama file dokumentasi (foto sebelum/sesudah)
            $table->string('dokumentasi_sebelum')->nullable();
            $table->string('dokumentasi_sesudah')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropForeign(['id_barang']);
        });
        Schema::dropIfExists('maintenances');
    }
};