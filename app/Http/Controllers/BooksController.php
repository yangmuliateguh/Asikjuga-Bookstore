<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books;
use App\Models\Isbn;
use App\Models\JenisBuku;
use App\Models\identity;
use Illuminate\Pagination\LengthAwarePaginator;


class BooksController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');
        $datas = Books::where('title', 'like', '%' . $search . '%' )->paginate(10)->withQueryString();
        return view('books.index', compact('datas'));
    }

    public function create()
    {
        $jenis = JenisBuku::all();
        $identitas = identity::all();
        return view('books.create', compact([
            'jenis',
            'identitas'
        ]));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'writer'=>'required|string|max:255',
            'summary' => 'required|string',
            'price'=>'sometimes|numeric',
            'photo' => 'mimes:jpeg,png|max:10240',
            'no_isbn' => 'string|max:255',
            'jenis_id' => 'sometimes',
            'identitas_buku' => 'required|min:1',
        ]);
        
        $data = $request->only([
            'title',
            'writer',
            'summary',
            'price',
            'jenis_id',
        ]);

        $books = Books::create($data);

        if($request->hasFile('photo')){
            $request->file('photo')->move('storage/photo/', $request->file('photo')->getClientOriginalName());
            $books->photo = $request->file('photo')->getClientOriginalName();
            $books->save();
        }

        $isbn = new Isbn;
        $isbn->no_isbn = $request->get('no_isbn');
        $books->isbns()->save($isbn);   

        $books->identity()->attach($request->input('identitas_buku'));

        return redirect()->route('dashboard.books.index')->with('success','Data berhasil ditambahkan');
    }

    public function show($id)
    {
        $datas = Books::find($id);
        return view('books.show', compact('datas'));
    }

    public function edit($id)
    {
        $datas = Books::find($id);
        $jenis = JenisBuku::all();
        $identitas = identity::all();
        return view('books.edit', compact([
            'datas',
            'jenis',
            'identitas'
        ]));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'writer'=>'required|string|max:255',
            'summary' => 'required|string',
            'price'=>'sometimes|numeric',
            'photo' => 'mimes:jpeg,png|max:10240',
            'no_isbn' => 'string|max:255',
            'jenis_id' => 'sometimes'
        ]);

        $datas = Books::find($id);
        $datas->title = $request->get('title');
        $datas->writer = $request->get('writer');
        $datas->summary = $request->get('summary');
        $datas->price = $request->get('price');
        $datas->jenis_id = $request->get('jenis_id');

        if($request->hasFile('photo')){
            $request->file('photo')->move('storage/photo/', $request->file('photo')->getClientOriginalName());
            $datas->photo = $request->file('photo')->getClientOriginalName();
        }

        $isbn = new Isbn;
        $isbn->no_isbn = $request->get('no_isbn');
        $datas->isbns()->save($isbn);   
        
        $datas->identity()->attach($request->input('identitas_buku'));

        $datas->save();
        return redirect()->route('dashboard.books.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $datas = Books::find($id);
        $datas->delete();
        return redirect()->route('dashboard.books.index')->with('success', 'Data berhasil dihapus');
    }
}
