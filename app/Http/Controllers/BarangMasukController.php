<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\Barang;
use App\Models\Supplier;

class BarangMasukController extends Controller
{

    public function index()
    {
        $data = BarangMasuk::with('barang','supplier')->get();
        return view('petugas.barang-masuk.index', compact('data'));
    }

    public function create()
    {
        $barang = Barang::all();
        $supplier = Supplier::all();

        return view('petugas.barang-masuk.create', compact('barang','supplier'));
    }

    public function store(Request $request)
    {
        BarangMasuk::create($request->except('_token'));

        // UPDATE STOK
        $barang = Barang::find($request->barang_id);
        $barang->stok += $request->jumlah;
        $barang->save();

        return redirect('/barang-masuk');
    }

    public function show($id){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}
}