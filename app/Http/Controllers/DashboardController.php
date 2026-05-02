<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books;
use App\Models\JenisBuku;
use App\Models\identity;

class DashboardController extends Controller
{
    public function index()
    {
        $buku = Books::all()->count();
        $jenis = JenisBuku::all()->count();
        $identitas = identity::all()->count();
        return view('dashboard.index', compact([
            'buku',
            'jenis',
            'identitas'
        ]));
    }
}
