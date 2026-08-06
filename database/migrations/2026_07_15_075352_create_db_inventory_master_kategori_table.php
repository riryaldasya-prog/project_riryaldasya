<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('db_inventory_master_kategori', function (Blueprint $table) {
            $table->id('id_kategori'); // <- CUKUP INI SAJA
            $table->string('nama_kategori', 100);
            $table->string('kode_kategori', 20);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('db_inventory_master_kategori');
    }
};