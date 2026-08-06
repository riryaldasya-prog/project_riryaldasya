<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MasterKategori;
use App\Models\MasterBarang;
use App\Models\MasterPerawatanBarang;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    public function run()
    {
        // Nonaktifkan foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate tables
        MasterPerawatanBarang::truncate();
        MasterBarang::truncate();
        MasterKategori::truncate();
        User::truncate();
        
        // Aktifkan kembali foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // =============================================
        // 1. Seeder Users
        // =============================================
        $users = [
            [
                'nama' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'level' => 'Admin',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Budi Santoso',
                'username' => 'budi',
                'password' => Hash::make('budi123'),
                'level' => 'Teknisi',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Siti Rahayu',
                'username' => 'siti',
                'password' => Hash::make('siti123'),
                'level' => 'Teknisi',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Agus Wijaya',
                'username' => 'agus',
                'password' => Hash::make('agus123'),
                'level' => 'Teknisi',
                'status' => 'Nonaktif'
            ],
            [
                'nama' => 'Dewi Lestari',
                'username' => 'dewi',
                'password' => Hash::make('dewi123'),
                'level' => 'Pimpinan',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Hendra Gunawan',
                'username' => 'hendra',
                'password' => Hash::make('hendra123'),
                'level' => 'Teknisi',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Rina Fitriani',
                'username' => 'rina',
                'password' => Hash::make('rina123'),
                'level' => 'Admin',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Tono Suhartono',
                'username' => 'tono',
                'password' => Hash::make('tono123'),
                'level' => 'Teknisi',
                'status' => 'Nonaktif'
            ]
        ];
        
        foreach ($users as $user) {
            User::create($user);
        }
        
        // =============================================
        // 2. Seeder Kategori
        // =============================================
        $kategoris = [
            [
                'nama_kategori' => 'Komputer & Laptop',
                'kode_kategori' => 'KMP-001',
                'deskripsi' => 'Segala jenis perangkat komputer dan laptop',
                'status' => 'Aktif'
            ],
            [
                'nama_kategori' => 'Perangkat Jaringan',
                'kode_kategori' => 'JAR-001',
                'deskripsi' => 'Switch, router, access point, dan perangkat jaringan lainnya',
                'status' => 'Aktif'
            ],
            [
                'nama_kategori' => 'Perangkat Audio Visual',
                'kode_kategori' => 'AV-001',
                'deskripsi' => 'Proyektor, layar, sound system, dan perangkat AV',
                'status' => 'Aktif'
            ],
            [
                'nama_kategori' => 'Perangkat Printer',
                'kode_kategori' => 'PRN-001',
                'deskripsi' => 'Printer, scanner, dan mesin fotokopi',
                'status' => 'Aktif'
            ],
            [
                'nama_kategori' => 'Perangkat Server',
                'kode_kategori' => 'SRV-001',
                'deskripsi' => 'Server dan perangkat pendukung server',
                'status' => 'Aktif'
            ],
            [
                'nama_kategori' => 'Aksesoris',
                'kode_kategori' => 'AKS-001',
                'deskripsi' => 'Kabel, adaptor, mouse, keyboard, dan aksesoris lainnya',
                'status' => 'Aktif'
            ],
            [
                'nama_kategori' => 'Perangkat Keamanan',
                'kode_kategori' => 'KMN-001',
                'deskripsi' => 'CCTV, akses kontrol, dan perangkat keamanan',
                'status' => 'Nonaktif'
            ]
        ];
        
        foreach ($kategoris as $kategori) {
            MasterKategori::create($kategori);
        }
        
        // =============================================
        // 3. Seeder Barang (20 item)
        // =============================================
        $barangs = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Laptop Dell XPS 13',
                'id_kategori' => 1,
                'merk' => 'Dell',
                'tipe' => 'XPS 13 9310',
                'spesifikasi' => 'Intel Core i7-1165G7, 16GB RAM, 512GB SSD, 13.4" FHD',
                'stok' => '8',
                'satuan' => 1,
                'harga_beli' => '18500000',
                'lokasi' => 'Ruang IT 1',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Laptop Lenovo ThinkPad',
                'id_kategori' => 1,
                'merk' => 'Lenovo',
                'tipe' => 'ThinkPad E14',
                'spesifikasi' => 'Intel Core i5-1135G7, 8GB RAM, 256GB SSD, 14" FHD',
                'stok' => '5',
                'satuan' => 1,
                'harga_beli' => '12500000',
                'lokasi' => 'Ruang IT 1',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'PC Desktop Acer',
                'id_kategori' => 1,
                'merk' => 'Acer',
                'tipe' => 'Veriton S',
                'spesifikasi' => 'Intel Core i5, 8GB RAM, 1TB HDD, Monitor 21.5"',
                'stok' => '10',
                'satuan' => 1,
                'harga_beli' => '9500000',
                'lokasi' => 'Ruang Kerja',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'MacBook Air M2',
                'id_kategori' => 1,
                'merk' => 'Apple',
                'tipe' => 'MacBook Air M2',
                'spesifikasi' => 'Apple M2, 8GB RAM, 256GB SSD, 13.6" Retina',
                'stok' => '3',
                'satuan' => 1,
                'harga_beli' => '22000000',
                'lokasi' => 'Ruang IT 2',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Switch Cisco 2960',
                'id_kategori' => 2,
                'merk' => 'Cisco',
                'tipe' => '2960-24TT-L',
                'spesifikasi' => '24 Port 10/100/1000, 2 Port SFP',
                'stok' => '4',
                'satuan' => 1,
                'harga_beli' => '8500000',
                'lokasi' => 'Ruang Server',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-006',
                'nama_barang' => 'Router MikroTik',
                'id_kategori' => 2,
                'merk' => 'MikroTik',
                'tipe' => 'RB750Gr3',
                'spesifikasi' => '5 Port Gigabit, 3 Core CPU',
                'stok' => '6',
                'satuan' => 1,
                'harga_beli' => '1200000',
                'lokasi' => 'Ruang Jaringan',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-007',
                'nama_barang' => 'Access Point Unifi',
                'id_kategori' => 2,
                'merk' => 'Ubiquiti',
                'tipe' => 'UAP-AC-PRO',
                'spesifikasi' => '802.11ac, 2.4/5 GHz, 450 Mbps',
                'stok' => '8',
                'satuan' => 1,
                'harga_beli' => '2500000',
                'lokasi' => 'Ruang Jaringan',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-008',
                'nama_barang' => 'Firewall Fortinet',
                'id_kategori' => 2,
                'merk' => 'Fortinet',
                'tipe' => 'FortiGate 60E',
                'spesifikasi' => 'Next-Generation Firewall, 10 Users',
                'stok' => '2',
                'satuan' => 1,
                'harga_beli' => '17500000',
                'lokasi' => 'Ruang Server',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-009',
                'nama_barang' => 'Proyektor Epson',
                'id_kategori' => 3,
                'merk' => 'Epson',
                'tipe' => 'EB-2150W',
                'spesifikasi' => '4000 Lumens, WXGA, HDMI',
                'stok' => '3',
                'satuan' => 1,
                'harga_beli' => '7500000',
                'lokasi' => 'Ruang Meeting',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-010',
                'nama_barang' => 'Layar Proyektor',
                'id_kategori' => 3,
                'merk' => 'Visutech',
                'tipe' => 'Manual Screen',
                'spesifikasi' => '120 Inch, 16:9 Aspect Ratio',
                'stok' => '5',
                'satuan' => 1,
                'harga_beli' => '1800000',
                'lokasi' => 'Ruang Meeting',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-011',
                'nama_barang' => 'Sound System Portable',
                'id_kategori' => 3,
                'merk' => 'JBL',
                'tipe' => 'PartyBox 310',
                'spesifikasi' => '240W, Bluetooth, 18 Jam Baterai',
                'stok' => '2',
                'satuan' => 1,
                'harga_beli' => '5800000',
                'lokasi' => 'Ruang Serbaguna',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-012',
                'nama_barang' => 'Printer Epson L3210',
                'id_kategori' => 4,
                'merk' => 'Epson',
                'tipe' => 'L3210',
                'spesifikasi' => 'Ink Tank, Print-Copy-Scan, Wi-Fi',
                'stok' => '7',
                'satuan' => 1,
                'harga_beli' => '2800000',
                'lokasi' => 'Ruang Admin',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-013',
                'nama_barang' => 'Printer HP LaserJet',
                'id_kategori' => 4,
                'merk' => 'HP',
                'tipe' => 'LaserJet MFP M140',
                'spesifikasi' => 'Black & White, Print-Copy-Scan, 20 ppm',
                'stok' => '4',
                'satuan' => 1,
                'harga_beli' => '4200000',
                'lokasi' => 'Ruang Admin',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-014',
                'nama_barang' => 'Scanner Epson',
                'id_kategori' => 4,
                'merk' => 'Epson',
                'tipe' => 'Perfection V19',
                'spesifikasi' => 'Photo Scanner, 4800 dpi',
                'stok' => '2',
                'satuan' => 1,
                'harga_beli' => '1500000',
                'lokasi' => 'Ruang Arsip',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-015',
                'nama_barang' => 'Server Dell PowerEdge',
                'id_kategori' => 5,
                'merk' => 'Dell',
                'tipe' => 'PowerEdge T440',
                'spesifikasi' => '2x Intel Xeon, 32GB RAM, 4TB HDD, RAID',
                'stok' => '1',
                'satuan' => 1,
                'harga_beli' => '45000000',
                'lokasi' => 'Ruang Server',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-016',
                'nama_barang' => 'Server HPE ProLiant',
                'id_kategori' => 5,
                'merk' => 'HPE',
                'tipe' => 'ProLiant ML350',
                'spesifikasi' => 'Intel Xeon, 16GB RAM, 2TB HDD',
                'stok' => '1',
                'satuan' => 1,
                'harga_beli' => '38000000',
                'lokasi' => 'Ruang Server',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-017',
                'nama_barang' => 'UPS APC 1500VA',
                'id_kategori' => 5,
                'merk' => 'APC',
                'tipe' => 'BX1500LI-MS',
                'spesifikasi' => '1500VA/900W, AVR, 12 Jam Backup',
                'stok' => '3',
                'satuan' => 1,
                'harga_beli' => '5500000',
                'lokasi' => 'Ruang Server',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-018',
                'nama_barang' => 'Kabel LAN CAT6',
                'id_kategori' => 6,
                'merk' => 'Generic',
                'tipe' => 'CAT6 UTP',
                'spesifikasi' => '50 Meter, Gigabit Ethernet',
                'stok' => '20',
                'satuan' => 1,
                'harga_beli' => '250000',
                'lokasi' => 'Gudang Aksesoris',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-019',
                'nama_barang' => 'Mouse Wireless Logitech',
                'id_kategori' => 6,
                'merk' => 'Logitech',
                'tipe' => 'M185',
                'spesifikasi' => 'Wireless, 2.4 GHz, 12 Bulan Baterai',
                'stok' => '15',
                'satuan' => 1,
                'harga_beli' => '350000',
                'lokasi' => 'Gudang Aksesoris',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ],
            [
                'kode_barang' => 'BRG-020',
                'nama_barang' => 'Keyboard Mechanical',
                'id_kategori' => 6,
                'merk' => 'Fantech',
                'tipe' => 'MaxPower MK881',
                'spesifikasi' => 'Mechanical Blue Switch, RGB',
                'stok' => '10',
                'satuan' => 1,
                'harga_beli' => '450000',
                'lokasi' => 'Gudang Aksesoris',
                'kondisi' => 'Baik',
                'status' => 'Aktif'
            ]
        ];
        
        foreach ($barangs as $barang) {
            MasterBarang::create($barang);
        }
        
        // =============================================
        // 4. Seeder Perawatan (15 item)
        // =============================================
        $perawatans = [
            [
                'id_barang' => 1,
                'id_teknis' => 2,
                'tanggal_perawatan' => '2026-06-15',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Performa sedikit lambat',
                'tindakan' => 'Bersihkan debu internal, ganti thermal paste, optimasi sistem',
                'biaya' => 750000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-09-15',
                'nama_ruang' => 'Ruang IT 1',
                'dokumentasi_sebelum' => 'laptop_sebelum_1.jpg',
                'dokumentasi_sesudah' => 'laptop_sesudah_1.jpg'
            ],
            [
                'id_barang' => 1,
                'id_teknis' => 3,
                'tanggal_perawatan' => '2026-03-10',
                'jenis_perawatan' => 'Korektif',
                'keluhan' => 'LCD berkedip',
                'tindakan' => 'Ganti LCD screen, tes koneksi',
                'biaya' => 2500000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-06-10',
                'nama_ruang' => 'Ruang IT 1',
                'dokumentasi_sebelum' => 'lcd_sebelum.jpg',
                'dokumentasi_sesudah' => 'lcd_sesudah.jpg'
            ],
            [
                'id_barang' => 2,
                'id_teknis' => 6,
                'tanggal_perawatan' => '2026-07-01',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Keyboard bermasalah',
                'tindakan' => 'Bersihkan keyboard, update driver',
                'biaya' => 350000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-10-01',
                'nama_ruang' => 'Ruang IT 1',
                'dokumentasi_sebelum' => null,
                'dokumentasi_sesudah' => null
            ],
            [
                'id_barang' => 5,
                'id_teknis' => 2,
                'tanggal_perawatan' => '2026-06-20',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Switch mulai panas',
                'tindakan' => 'Bersihkan ventilasi, cek fan, update firmware',
                'biaya' => 500000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-09-20',
                'nama_ruang' => 'Ruang Server',
                'dokumentasi_sebelum' => 'switch_sebelum.jpg',
                'dokumentasi_sesudah' => 'switch_sesudah.jpg'
            ],
            [
                'id_barang' => 6,
                'id_teknis' => 3,
                'tanggal_perawatan' => '2026-05-15',
                'jenis_perawatan' => 'Korektif',
                'keluhan' => 'Router sering restart',
                'tindakan' => 'Ganti power adapter, reset konfigurasi',
                'biaya' => 350000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-08-15',
                'nama_ruang' => 'Ruang Jaringan',
                'dokumentasi_sebelum' => null,
                'dokumentasi_sesudah' => null
            ],
            [
                'id_barang' => 7,
                'id_teknis' => 6,
                'tanggal_perawatan' => '2026-07-05',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Sinyal intermittent',
                'tindakan' => 'Update firmware, reposition AP',
                'biaya' => 450000.00,
                'hasil' => 'Tidak Berhasil',
                'jadwal_berikutnya' => '2026-07-15',
                'nama_ruang' => 'Ruang Jaringan',
                'dokumentasi_sebelum' => 'ap_sebelum.jpg',
                'dokumentasi_sesudah' => null
            ],
            [
                'id_barang' => 9,
                'id_teknis' => 3,
                'tanggal_perawatan' => '2026-06-10',
                'jenis_perawatan' => 'Korektif',
                'keluhan' => 'Gambar buram',
                'tindakan' => 'Bersihkan lensa, cek kabel HDMI, reset settings',
                'biaya' => 300000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-09-10',
                'nama_ruang' => 'Ruang Meeting',
                'dokumentasi_sebelum' => 'proyektor_sebelum.jpg',
                'dokumentasi_sesudah' => 'proyektor_sesudah.jpg'
            ],
            [
                'id_barang' => 9,
                'id_teknis' => 6,
                'tanggal_perawatan' => '2026-04-20',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Warna tidak akurat',
                'tindakan' => 'Kalibrasi warna, cek lampu',
                'biaya' => 250000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-07-20',
                'nama_ruang' => 'Ruang Meeting',
                'dokumentasi_sebelum' => null,
                'dokumentasi_sesudah' => null
            ],
            [
                'id_barang' => 12,
                'id_teknis' => 2,
                'tanggal_perawatan' => '2026-06-25',
                'jenis_perawatan' => 'Korektif',
                'keluhan' => 'Print hasil bergaris',
                'tindakan' => 'Bersihkan head printer, alignment',
                'biaya' => 200000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-09-25',
                'nama_ruang' => 'Ruang Admin',
                'dokumentasi_sebelum' => 'printer_sebelum.jpg',
                'dokumentasi_sesudah' => 'printer_sesudah.jpg'
            ],
            [
                'id_barang' => 13,
                'id_teknis' => 3,
                'tanggal_perawatan' => '2026-05-30',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Kertas sering macet',
                'tindakan' => 'Bersihkan roller, ganti pickup roller',
                'biaya' => 450000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-08-30',
                'nama_ruang' => 'Ruang Admin',
                'dokumentasi_sebelum' => null,
                'dokumentasi_sesudah' => null
            ],
            [
                'id_barang' => 15,
                'id_teknis' => 2,
                'tanggal_perawatan' => '2026-06-05',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Server overheating',
                'tindakan' => 'Bersihkan heatsink, cek fan, optimize cooling',
                'biaya' => 1200000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-09-05',
                'nama_ruang' => 'Ruang Server',
                'dokumentasi_sebelum' => 'server_sebelum.jpg',
                'dokumentasi_sesudah' => 'server_sesudah.jpg'
            ],
            [
                'id_barang' => 16,
                'id_teknis' => 6,
                'tanggal_perawatan' => '2026-07-01',
                'jenis_perawatan' => 'Korektif',
                'keluhan' => 'HDD Error Warning',
                'tindakan' => 'Ganti HDD, rebuild RAID, backup data',
                'biaya' => 3500000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-10-01',
                'nama_ruang' => 'Ruang Server',
                'dokumentasi_sebelum' => 'hdd_sebelum.jpg',
                'dokumentasi_sesudah' => 'hdd_sesudah.jpg'
            ],
            [
                'id_barang' => 17,
                'id_teknis' => 3,
                'tanggal_perawatan' => '2026-04-15',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Baterai UPS lemah',
                'tindakan' => 'Ganti baterai UPS, test load',
                'biaya' => 800000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-07-15',
                'nama_ruang' => 'Ruang Server',
                'dokumentasi_sebelum' => null,
                'dokumentasi_sesudah' => null
            ],
            [
                'id_barang' => 18,
                'id_teknis' => 2,
                'tanggal_perawatan' => '2026-07-10',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'Kabel LAN terkelupas',
                'tindakan' => 'Ganti konektor RJ45, test continuity',
                'biaya' => 150000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-10-10',
                'nama_ruang' => 'Gudang Aksesoris',
                'dokumentasi_sebelum' => 'kabel_sebelum.jpg',
                'dokumentasi_sesudah' => 'kabel_sesudah.jpg'
            ],
            [
                'id_barang' => 3,
                'id_teknis' => 6,
                'tanggal_perawatan' => '2026-06-28',
                'jenis_perawatan' => 'Preventive',
                'keluhan' => 'PC sering blue screen',
                'tindakan' => 'Update driver, cek RAM, scan virus',
                'biaya' => 400000.00,
                'hasil' => 'Berhasil',
                'jadwal_berikutnya' => '2026-09-28',
                'nama_ruang' => 'Ruang Kerja',
                'dokumentasi_sebelum' => null,
                'dokumentasi_sesudah' => null
            ]
        ];
        
        foreach ($perawatans as $perawatan) {
            MasterPerawatanBarang::create($perawatan);
        }
        
        $this->command->info('✅ Inventory Seeder completed successfully!');
        $this->command->info('📊 Total Users: ' . User::count());
        $this->command->info('📊 Total Categories: ' . MasterKategori::count());
        $this->command->info('📊 Total Items: ' . MasterBarang::count());
        $this->command->info('📊 Total Maintenance Records: ' . MasterPerawatanBarang::count());
    }
}