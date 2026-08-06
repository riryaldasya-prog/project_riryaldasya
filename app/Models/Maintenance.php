<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $table = 'maintenances';
    protected $primaryKey = 'id_perawatan';
    
    protected $fillable = [
        'id_barang', 'id_teknis', 'tanggal_perawatan', 'jenis_perawatan',
        'keluhan', 'tindakan', 'biaya', 'hasil', 'jadwal_berikutnya',
        'nama_ruang', 'dokumentasi_sebelum', 'dokumentasi_sesudah'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'id_barang', 'id_barang');
    }
}