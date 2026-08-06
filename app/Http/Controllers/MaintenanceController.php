<?php
namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Item;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with('item')->get();
        return view('maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $items = Item::all();
        return view('maintenances.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'tanggal_perawatan' => 'required|date',
            'jenis_perawatan' => 'required'
        ]);

        Maintenance::create($request->all());
        return redirect()->route('maintenances.index')->with('success', 'Data perawatan berhasil disimpan!');
    }
}