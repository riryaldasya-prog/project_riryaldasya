<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('db_inventory_users', function (Blueprint $table) {
            $table->increments('id_user'); // <- Menggunakan increments (integer auto increment)
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('level', ['Admin', 'Teknisi', 'Pimpinan'])->default('Teknisi');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('db_inventory_users');
    }
};