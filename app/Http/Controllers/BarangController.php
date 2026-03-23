<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use Illuminate\Http\Request;
use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class BarangController extends Controller
{
    public function show($id)
    {
        $barang = \App\Models\Barang::findOrFail($id);
        return view('admin.barang.show', compact('barang'));
    }
    public function index(Request $request)
    {
        $search = $request->search;

        if($search){
            $barang = \App\Models\Barang::where('nama_barang', 'like', "%$search%")
                ->orWhere('kode_barang', 'like', "%$search%")
                ->get();
        } else {
            $barang = \App\Models\Barang::all();
        }
    
        return view('admin.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('admin.barang.create');
    }

    public function store(Request $request)
    {
        Barang::create($request->except('_token'));

        return redirect('/barang')->with('success','Barang berhasil ditambah');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->except('_token','_method'));

        return redirect('/barang')->with('success','Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect('/barang')->with('success','Barang berhasil dihapus');
    }

    // public function exportExcel()
    // {
    //     return Excel::download(new BarangExport, 'data-barang.xlsx');
    // }

    // public function exportPDF()
    // {
    //     $barang = Barang::all();
    //     $pdf = Pdf::loadView('admin.barang.pdf', compact('barang'));
    //     return $pdf->download('data-barang.pdf');
    // }
}