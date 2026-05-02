<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\identity;

class IdentityController extends Controller
{
    public function index()
    {
        $datas = identity::get();

        return view('identitas.index', compact('datas'));
    }

    public function create()
    {
        return view('identitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'identitas_buku'=>'required|string|max:255',
        ]);
        
        $data = $request->only([
            'identitas_buku',
        ]);

        identity::create($data);

        return redirect()->route('dashboard.identitas.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $datas = identity::find($id);
        return view('identitas.edit', compact([
            'datas',
        ]));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'identitas_buku'=>'required|string|max:255',
        ]);

        $datas = identity::find($id);
        $datas->identitas_buku = $request->get('identitas_buku');
        
        $datas->save();
        return redirect()->route('dashboard.identitas.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $datas = identity::find($id);
        $datas->delete();
        return redirect()->route('dashboard.identitas.index')->with('success', 'Data berhasil dihapus');
    }
}
