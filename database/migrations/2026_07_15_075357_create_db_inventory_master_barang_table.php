<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('db_inventory_master_barang', function (Blueprint $table) {
            $table->id('id_barang'); // <- CUKUP INI SAJA
            $table->string('kode_barang', 255);
            $table->string('nama_barang', 255);
            $table->unsignedBigInteger('id_kategori'); // <- Harus sama dengan tipe di tabel kategori
            $table->string('merk', 255)->nullable();
            $table->string('tipe', 255)->nullable();
            $table->text('spesifikasi')->nullable();
            $table->string('stok', 255)->nullable();
            $table->decimal('satuan', 10, 0)->nullable();
            $table->string('harga_beli', 255)->nullable();
            $table->string('lokasi', 255)->nullable();
            $table->string('kondisi', 255)->nullable();
            $table->string('status', 255)->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('db_inventory_master_kategori')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('db_inventory_master_barang');
    }
};