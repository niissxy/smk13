<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::all();
        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|unique:xtb_customer',
            'customer_name' => 'required',
            'email' => 'required',
            'nomor_telepon' => 'required',
            'alamat' => 'required',
            'diskon' => 'required',
        ], [
            'customer_id.required' => 'ID Customer harus diisi',
            'customer_id.unique' => 'ID Customer sudah ada',
            'customer_name.required' => 'Customer harus diisi',
            'email.required' => 'Email harus diisi',
            'nomor_telepon.required' => 'Nomor Telepon harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'diskon.required' => 'Diskon harus diisi',
        ]);

        $data = [
            'customer_id' => $request->customer_id,
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
            'diskon' => $request->diskon,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $data = Customer::create($data);

        if ($data) {
            return redirect()->route('customer.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('customer.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $customer_id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $customer_id)
    {
        $customers = Customer::where('customer_id', $customer_id)->first();
        return view('customer.edit', compact('customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $customer_id)
    {
        $data = [
            'customer_id' => $request->customer_id,
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
            'diskon' => $request->diskon,
            'updated_at' => now(),
        ];

        Customer::where('customer_id', $customer_id)->update($data);

        if ($data) {
            return redirect()->route('customer.index')->with('success', 'Data berhasil diperbarui');
        } else {
            return redirect()->route('customer.index')->with('error', 'Data gagal diperbarui');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $customer_id)
    {
        $customers = Customer::where('customer_id', $customer_id)->delete();
        return redirect()->route('customer.index')->with('success', 'Data berhasil dihapus');
    }
}
