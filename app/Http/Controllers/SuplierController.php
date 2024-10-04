<?php

namespace App\Http\Controllers;

use App\Models\Suplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suplier = Suplier::all();
        return view('suplier.index', ['suplier' => $suplier]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('suplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'id_suplier' => 'required|unique:xtb_suplier',
                'nama_suplier' => 'required',
                'alamat_suplier' => 'required',
                'telepon_suplier' => 'required',
            ],
            [
                'id_suplier.required' => 'ID Suplier harus diisi',
                'id_suplier.unique' => 'ID Suplier sudah ada',
                'nama_suplier.required' => 'Nama Suplier harus diisi',
                'alamat_suplier.required' => 'Alamat Suplier harus diisi',
                'telepon_suplier.required' => 'Telepon Suplier harus diisi',
            ]
            );

            $suplier = [
                'id_suplier' => $request->id_suplier,
                'nama_suplier' => $request->nama_suplier,
                'alamat_suplier' => $request->alamat_suplier,
                'telepon_suplier' => $request->telepon_suplier
            ];

            $suplier = Suplier::create($suplier);

            if ($suplier) {
                return redirect()->route('suplier.index')->with('succes', 'Data berhasil ditambahkan');
            } else {
                return redirect()->route('suplier.index')->with('error', 'Data gagal ditambahkan');
            }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_suplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_suplier)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_suplier)
    {
        //
    }
}
