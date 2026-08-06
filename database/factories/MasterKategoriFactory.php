<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\MasterKategori;

class MasterKategoriFactory extends Factory
{
    protected $model = MasterKategori::class;
    
    public function definition()
    {
        $kategori = [
            'Komputer & Laptop' => 'KMP-001',
            'Perangkat Jaringan' => 'JAR-001',
            'Perangkat Audio Visual' => 'AV-001',
            'Perangkat Printer' => 'PRN-001',
            'Perangkat Server' => 'SRV-001',
            'Aksesoris' => 'AKS-001',
            'Perangkat Keamanan' => 'KMN-001'
        ];
        
        $nama = $this->faker->randomElement(array_keys($kategori));
        
        return [
            'nama_kategori' => $nama,
            'kode_kategori' => $kategori[$nama],
            'deskripsi' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['Aktif', 'Nonaktif']),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
}