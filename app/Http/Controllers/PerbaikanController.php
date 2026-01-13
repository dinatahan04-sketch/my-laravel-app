<?php

namespace App\Http\Controllers;

use App\Models\Perbaikan;
use App\Models\Laporan;
use Illuminate\Http\Request;

class PerbaikanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Perbaikan::with('laporan')->get();
        return view('perbaikan.index', compact('rows'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $laporan = Laporan::all();
        return view('perbaikan.create', compact('laporan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'laporan_id' => 'required',
        'tanggal_perbaikan' => 'required',
        'metode_perbaikan' => 'required',
        'biaya_perbaikan' => 'required',
        'keterangan' => 'required',
        'status_perbaikan' => 'required',
        'laporan_id' => 'required|exists:tb_laporan_kerusakan,laporan_id',

    ]);

        Perbaikan::create($request->all());
        
        return redirect('/perbaikan');
        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $row = Perbaikan::findOrFail($id);
        $laporan = Laporan::all();

        return view('perbaikan.edit', compact('row', 'laporan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
        $request->validate([
            'laporan_id' => 'required',
            'tanggal_perbaikan' => 'required',
            'metode_perbaikan' => 'required',
            'biaya_perbaikan' => 'required',
            'keterangan' => 'required',
            'status_perbaikan' => 'required',
            'laporan_id' => 'required|exists:tb_laporan_kerusakan,laporan_id',
            ]);

        Perbaikan::findOrFail($id)->update($request->all());

        return redirect('/perbaikan');
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Perbaikan::findOrFail($id);
        $row->delete();

        return redirect('/perbaikan');
    }
}
