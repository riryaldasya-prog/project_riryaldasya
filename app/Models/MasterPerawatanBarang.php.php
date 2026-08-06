<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPerawatanBarang extends Model
{
    use HasFactory;
    
    protected $table = 'db_inventory_master_perawatan_barang';
    protected $primaryKey = 'id_perawatan';
    protected $fillable = [
        'id_barang', 'id_teknis', 'tanggal_perawatan', 'jenis_perawatan',
        'keluhan', 'tindakan', 'biaya', 'hasil', 'jadwal_berikutnya',
        'nama_ruang', 'dokumentasi_sebelum', 'dokumentasi_sesudah'
    ];
    
    protected $casts = [
        'tanggal_perawatan' => 'date',
        'jadwal_berikutnya' => 'date',
        'biaya' => 'decimal:2'
    ];
    
    public function barang()
    {
        return $this->belongsTo(MasterBarang::class, 'id_barang', 'id_barang');
    }
    
    public function teknisi()
    {
        return $this->belongsTo(User::class, 'id_teknis', 'id_user');
    }
}