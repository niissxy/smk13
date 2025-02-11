<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
        ]);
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
        //
        $users = User::where('id', $id)->first();
        return view('user.edit', ['users' => $users]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        //
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'level_akses' => 'required',
            'picture' => 'required|file'
        ]);
        $data = [
            'id' => $request->id,
            'name' => $request->name,
            'email' => $request->email,
            'level_akses' => $request->level_akses,
            'picture' => $request->picture
        ];

        if ($request->file('picture')) {
            $data['picture'] = $request->file('picture')->getClientOriginalName();
            $user = User::where('id', $id)->first();
            if (file_exists(public_path('lte/src/assets/img/' . $user->picture) && $user->picture != null)) {
                unlink(public_path('lte/src/assets/img/' . $user->picture));
            }
        } else {
            $data['picture'] = $request->picture;
        }

        User::where('id', $id)->update($data);

        if ($data) {
            if ($request->file('picture')->isValid()) {
                $request->file('picture')->move(public_path('lte/src/assets/img'), $request->file('picture')->getClientOriginalName());
                return redirect()->route('user.index')->with('success', 'Data berhasil diubah');
            } else {
                return redirect()->route('user.index')->with('error', 'The file "' . $request->file('picture')->getClientOriginalName() . '" was not uploaded due to an unknown error.');
            }
        } else {
            return redirect()->route('user.index')->with('error', 'Data gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::where('id', $id)->first();
        if ($user) {
            $user->delete();
            return redirect('user')->withSuccess('Data user berhasil dihapus..');
        } else {
            return redirect('user')->with('error', 'Data user gagal dihapus..');
        }
    }
}
