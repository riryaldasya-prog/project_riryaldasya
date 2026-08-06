<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\MasterBarang;
use App\Models\MasterKategori;

class MasterBarangFactory extends Factory
{
    protected $model = MasterBarang::class;
    
    public function definition()
    {
        $barang = [
            'Laptop Dell XPS 13' => ['Dell', 'XPS 13 9310'],
            'Laptop Lenovo ThinkPad' => ['Lenovo', 'ThinkPad E14'],
            'PC Desktop Acer' => ['Acer', 'Veriton S'],
            'MacBook Air M2' => ['Apple', 'MacBook Air M2'],
            'Switch Cisco 2960' => ['Cisco', '2960-24TT-L'],
            'Router MikroTik' => ['MikroTik', 'RB750Gr3'],
            'Access Point Unifi' => ['Ubiquiti', 'UAP-AC-PRO'],
            'Firewall Fortinet' => ['Fortinet', 'FortiGate 60E'],
            'Proyektor Epson' => ['Epson', 'EB-2150W'],
            'Layar Proyektor' => ['Visutech', 'Manual Screen'],
            'Sound System Portable' => ['JBL', 'PartyBox 310'],
            'Printer Epson L3210' => ['Epson', 'L3210'],
            'Printer HP LaserJet' => ['HP', 'LaserJet MFP M140'],
            'Scanner Epson' => ['Epson', 'Perfection V19'],
            'Server Dell PowerEdge' => ['Dell', 'PowerEdge T440'],
            'Server HPE ProLiant' => ['HPE', 'ProLiant ML350'],
            'UPS APC 1500VA' => ['APC', 'BX1500LI-MS'],
            'Kabel LAN CAT6' => ['Generic', 'CAT6 UTP'],
            'Mouse Wireless Logitech' => ['Logitech', 'M185'],
            'Keyboard Mechanical' => ['Fantech', 'MaxPower MK881']
        ];
        
        $nama = $this->faker->randomElement(array_keys($barang));
        $merk_tipe = $barang[$nama];
        
        return [
            'kode_barang' => 'BRG-' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'nama_barang' => $nama,
            'id_kategori' => MasterKategori::inRandomOrder()->first()->id_kategori ?? 1,
            'merk' => $merk_tipe[0],
            'tipe' => $merk_tipe[1],
            'spesifikasi' => $this->faker->sentence(10),
            'stok' => $this->faker->numberBetween(1, 20),
            'satuan' => 1,
            'harga_beli' => $this->faker->numberBetween(1000000, 50000000),
            'lokasi' => $this->faker->randomElement(['Ruang IT 1', 'Ruang Server', 'Ruang Meeting', 'Gudang']),
            'kondisi' => $this->faker->randomElement(['Baik', 'Rusak Ringan', 'Rusak Berat']),
            'status' => $this->faker->randomElement(['Aktif', 'Nonaktif']),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
}