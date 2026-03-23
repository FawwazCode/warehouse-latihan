<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $masuk = BarangMasuk::with('barang')->get()->map(function($item){
            return [
                'tanggal' => $item->tanggal,
                'nama_barang' => $item->barang->nama_barang,
                'jenis' => 'Masuk',
                'jumlah' => $item->jumlah,
                'supplier' => $item->supplier->nama_supplier ?? '-'
            ];
        });

        $keluar = BarangKeluar::with('barang')->get()->map(function($item){
            return [
                'tanggal' => $item->tanggal,
                'nama_barang' => $item->barang->nama_barang,
                'jenis' => 'Keluar',
                'jumlah' => $item->jumlah,
                'supplier' => '-'
            ];
        });

        $data = $masuk->concat($keluar)->sortBy('tanggal');
        return view('manajer.laporan.index', compact('data'));
    }

    public function exportPDF()
    {
        $masuk = BarangMasuk::with('barang')->get()->map(function ($item){
            return [
                'tanggal' => $item->tanggal,
                'nama_barang' => $item->barang->nama_barang,
                'jenis' => 'Masuk',
                'jumlah' => $item->jumlah,
                'supplier' => $item->supplier->nama_supplier ?? '-'
            ];
        });

        $keluar = BarangKeluar::with('barang')->get()->map(function ($item){
            return [
                'tanggal' => $item->tanggal,
                'nama_barang' => $item->barang->nama_barang,
                'jenis' => 'Keluar',
                'jumlah' => $item->jumlah,
                'supplier' => '-'
            ];
        });

        $data = $masuk->concat($keluar)->sortBy('tanggal');
        $pdf = Pdf::loadview('manajer.laporan.pdf', compact('data'));
        return $pdf->download('laporan-transaksi.pdf');
    }
}
