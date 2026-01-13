<?php

namespace App\Http\Controllers;

use App\Models\Jalan;
use App\Models\Laporan;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $rows = Laporan::with('Jalan')->get();
        return view('laporan.index', compact('rows'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jalan = Jalan::all();
        return view('laporan.create', compact('jalan'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'jalan_id' => 'required',
        'tanggal_laporan' => 'required',
        'jenis_kerusakan' => 'required',
        'tingkat_kerusakan' => 'required',
        'keterangan' => 'required',
        'status_laporan' => 'required',
        'jalan_id' => 'required|exists:tb_jalan,jalan_id',
    ]);

        Laporan::create($request->all());
        
        return redirect('/laporan');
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
        $row = Laporan::findOrFail($id);
        $jalan = Jalan::all();

        return view('laporan.edit', compact('row', 'jalan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
        $request->validate([
        'jalan_id' => 'required',
        'tanggal_laporan' => 'required',
        'jenis_kerusakan' => 'required',
        'tingkat_kerusakan' => 'required',
        'keterangan' => 'required',
        'status_laporan' => 'required',
        'jalan_id' => 'required|exists:tb_jalan,jalan_id',
        ]);

        Laporan::findOrFail($id)->update($request->all());

        return redirect('/laporan');
    }

    public function jalan()
    {
        return $this->belongsTo(Jalan::class, 'jalan_id');
    }

    public function perbaikan()
    {
        return $this->hasMany(Perbaikan::class, 'laporan_id');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Laporan::findOrFail($id);
        $row->delete();

        return redirect('/laporan');
    }
}
