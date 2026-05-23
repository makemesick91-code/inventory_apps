<?php
namespace App\Http\Controllers;
use App\Models\RuangDental;
use App\Models\Cabang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RuangDentalController extends Controller {
    public function index(Request $request): View {
        $query = RuangDental::with('cabang')->withCount('barang');
        if ($request->cabang_id) $query->where('cabang_id', $request->cabang_id);
        $ruangDental = $query->orderBy('nama')->paginate(15)->withQueryString();
        $cabang = Cabang::where('is_active', true)->orderBy('nama')->get();
        return view('ruang-dental.index', compact('ruangDental', 'cabang'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'cabang_id' => 'required|exists:cabang,id',
            'deskripsi' => 'nullable|string|max:255',
        ]);
        $validated['kode'] = RuangDental::generateKode();
        $ruang = RuangDental::create($validated);
        ActivityLog::catat('Tambah Ruang Dental', $ruang, [], $ruang->toArray());
        return redirect()->route('ruang-dental.index')->with('success', 'Ruang dental berhasil ditambahkan.');
    }

    public function update(Request $request, RuangDental $ruangDental): RedirectResponse {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'cabang_id' => 'required|exists:cabang,id',
            'deskripsi' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);
        $dataLama = $ruangDental->toArray();
        $validated['is_active'] = $request->boolean('is_active');
        $ruangDental->update($validated);
        ActivityLog::catat('Update Ruang Dental', $ruangDental, $dataLama, $ruangDental->toArray());
        return redirect()->route('ruang-dental.index')->with('success', 'Ruang dental berhasil diperbarui.');
    }

    public function destroy(RuangDental $ruangDental): RedirectResponse {
        if ($ruangDental->barang()->exists()) {
            return redirect()->route('ruang-dental.index')->with('error', 'Ruang dental tidak dapat dihapus karena masih memiliki barang.');
        }
        ActivityLog::catat('Hapus Ruang Dental', $ruangDental, $ruangDental->toArray(), []);
        $ruangDental->delete();
        return redirect()->route('ruang-dental.index')->with('success', 'Ruang dental berhasil dihapus.');
    }
}
