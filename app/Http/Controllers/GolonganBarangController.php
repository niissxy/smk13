<?php

namespace App\Http\Controllers;

use App\Models\GolonganBarang;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GolonganBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $golongan = GolonganBarang::all();
        return view('golongan.index', ['golongan' => $golongan]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(GolonganBarang $golonganBarang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GolonganBarang $golonganBarang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GolonganBarang $golonganBarang)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GolonganBarang $golonganBarang)
    {
        //
    }
}
