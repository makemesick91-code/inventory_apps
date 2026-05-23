<?php

namespace App\Http\Controllers;

use App\Models\MutasiStok;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MutasiStokController extends Controller
{
    public function index(Request $request): View
    {
        $query = MutasiStok::with(['barang.satuan', 'user']);

        if ($request->barang_id) {
            $query->where('barang_id', $request->barang_id);
        }
        if ($request->tipe) {
            $query->where('tipe', $request->tipe);
        }
        if ($request->tanggal_dari) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $mutasi = $query->latest()->paginate(20)->withQueryString();
        $barang = Barang::where('is_active', true)->orderBy('nama')->get(['id', 'nama', 'kode']);

        return view('mutasi.index', compact('mutasi', 'barang'));
    }
}
