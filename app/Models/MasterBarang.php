<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterBarang extends Model
{
    use HasFactory;
    
    protected $table = 'db_inventory_master_barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = [
        'kode_barang', 'nama_barang', 'id_kategori', 'merk', 'tipe',
        'spesifikasi', 'stok', 'satuan', 'harga_beli', 'lokasi',
        'kondisi', 'status'
    ];
    
    public function kategori()
    {
        return $this->belongsTo(MasterKategori::class, 'id_kategori', 'id_kategori');
    }
    
    public function perawatan()
    {
        return $this->hasMany(MasterPerawatanBarang::class, 'id_barang', 'id_barang');
    }
}