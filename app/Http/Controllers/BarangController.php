<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index() {
        $data = Barang::all();
        return view('barang-table', compact('data'));
    }

    public function form() {
        return view('barang-form');
    }

    public function store(Request $request) {
        Barang::create($request->all());
        return redirect('/barang')->with('success', 'Data berhasil ditambahkan!');
    }
}
