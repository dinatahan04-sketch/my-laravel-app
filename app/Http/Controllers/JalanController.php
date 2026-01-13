<?php

namespace App\Http\Controllers;

use App\Models\Jalan;
use Illuminate\Http\Request;

class JalanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Jalan::all();
        return view('jalan.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jalan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Jalan::create([
            'nama_jalan' => $request->nama_jalan,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'panjang_jalan' => $request->panjang_jalan,
        ]);
        
        return redirect('/jalan');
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
    public function edit(string $id)
    {
        $row = Jalan::findOrFail($id);
        return view('jalan.edit', compact('row'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $row = Jalan::findOrFail($id);
        $row->update([
            'nama_jalan' => $request->nama_jalan,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'panjang_jalan' => $request->panjang_jalan,
        ]);

        return redirect('/jalan');
    }

    public function korban()
    {
        return $this->hasMany(Korban::class, 'jalan_id');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Jalan::findOrFail($id);
        $row->delete();

        return redirect('/jalan');
    }
}