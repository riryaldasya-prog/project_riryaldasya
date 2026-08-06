<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterKategori extends Model
{
    use HasFactory;
    
    protected $table = 'db_inventory_master_kategori';
    protected $primaryKey = 'id_kategori';
    protected $fillable = [
        'nama_kategori', 'kode_kategori', 'deskripsi', 'status'
    ];
    
    public function barang()
    {
        return $this->hasMany(MasterBarang::class, 'id_kategori', 'id_kategori');
    }
}