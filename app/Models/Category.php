<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Nama tabel sesuai database
    protected $table = 'db_inventory_master_kategori';
    protected $primaryKey = 'id_kategori';
    
    protected $fillable = [
        'id_kategori',
        'nama_kategori', 
        'kode_kategori', 
        'deskripsi', 
        'status'
    ];

    public function items()
    {
        return $this->hasMany(Item::class, 'id_kategori', 'id_kategori');
    }
}