<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPerangkat = Item::count();
        $kondisiBaik = Item::where('kondisi', 'Baik')->count();
        $rusakTotal = Item::where('kondisi', 'Rusak Total')->count();
        
        $perbaikanRingan = Item::where('kondisi', 'Perlu Perbaikan Ringan')->count();
        $perawatanSelesai = Maintenance::where('hasil', 'Berhasil')->count();
        $perawatanPending = Maintenance::where('hasil', 'Tidak Berhasil')->count();

        return view('dashboard', compact(
            'totalPerangkat', 
            'kondisiBaik', 
            'rusakTotal',
            'perbaikanRingan', 
            'perawatanSelesai', 
            'perawatanPending'
        ));
    }
}