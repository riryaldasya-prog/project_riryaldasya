<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Nama tabel sesuai database
    protected $table = 'db_inventory_master_barang';
    protected $primaryKey = 'id_barang';
    
    protected $fillable = [
        'id_barang',
        'kode_barang', 
        'nama_barang', 
        'id_kategori', 
        'merk', 
        'tipe',
        'spesifikasi', 
        'stok', 
        'satuan', 
        'harga_beli', 
        'lokasi',
        'kondisi', 
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_kategori', 'id_kategori');
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'id_barang', 'id_barang');
    }
}