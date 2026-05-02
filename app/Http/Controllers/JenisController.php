<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisBuku;

class JenisController extends Controller
{
    public function index()
    {
        $datas = JenisBuku::get();

        return view('jenis.index', compact('datas'));
    }

    public function create()
    {
        return view('jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_buku'=>'required|string|max:255',
        ]);
        
        $data = $request->only([
            'jenis_buku',
        ]);

        JenisBuku::create($data);

        return redirect()->route('dashboard.jenis.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $datas = JenisBuku::find($id);
        return view('jenis.edit', compact([
            'datas',
        ]));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_buku'=>'required|string|max:255',
        ]);

        $datas = JenisBuku::find($id);
        $datas->jenis_buku = $request->get('jenis_buku');
        
        $datas->save();
        return redirect()->route('dashboard.jenis.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $datas = JenisBuku::find($id);
        $datas->delete();
        return redirect()->route('dashboard.jenis.index')->with('success', 'Data berhasil dihapus');
    }
}
