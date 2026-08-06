<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\MasterPerawatanBarang;
use App\Models\MasterBarang;
use App\Models\User;

class MasterPerawatanBarangFactory extends Factory
{
    protected $model = MasterPerawatanBarang::class;
    
    public function definition()
    {
        return [
            'id_barang' => MasterBarang::inRandomOrder()->first()->id_barang ?? 1,
            'id_teknis' => User::where('level', 'Teknisi')->inRandomOrder()->first()->id_user ?? 1,
            'tanggal_perawatan' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'jenis_perawatan' => $this->faker->randomElement(['Preventive', 'Korektif']),
            'keluhan' => $this->faker->sentence(),
            'tindakan' => $this->faker->sentence(8),
            'biaya' => $this->faker->numberBetween(100000, 5000000),
            'hasil' => $this->faker->randomElement(['Berhasil', 'Tidak Berhasil']),
            'jadwal_berikutnya' => $this->faker->dateTimeBetween('now', '+6 months'),
            'nama_ruang' => $this->faker->randomElement(['Ruang IT 1', 'Ruang Server', 'Ruang Meeting', 'Ruang Admin']),
            'dokumentasi_sebelum' => $this->faker->optional()->imageUrl(),
            'dokumentasi_sesudah' => $this->faker->optional()->imageUrl(),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
}