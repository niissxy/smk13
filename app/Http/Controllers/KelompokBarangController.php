<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KelompokBarang;
use App\Models\User;

class KelompokBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $kelompokBarang = KelompokBarang::all();
        return view('kelompokBarang.index', [$kelompokBarang]);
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
    public function show(KelompokBarang $kelompokBarang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KelompokBarang $kelompokBarang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KelompokBarang $kelompokBarang)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KelompokBarang $kelompokBarang)
    {
        //
    }
}
