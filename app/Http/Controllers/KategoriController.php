<?php
namespace App\Http\Controllers;
use App\Models\KategoriBarang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KategoriController extends Controller {
    public function index(): View {
        $kategori = KategoriBarang::withCount('barang')->latest()->paginate(15);
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_barang,nama',
            'kode' => 'required|string|max:20|unique:kategori_barang,kode',
            'deskripsi' => 'nullable|string',
        ]);
        $kategori = KategoriBarang::create($validated);
        ActivityLog::catat('Tambah Kategori', $kategori, [], $kategori->toArray());
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriBarang $kategori): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_barang,nama,'.$kategori->id,
            'kode' => 'required|string|max:20|unique:kategori_barang,kode,'.$kategori->id,
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $dataLama = $kategori->toArray();
        $kategori->update($validated);
        ActivityLog::catat('Update Kategori', $kategori, $dataLama, $kategori->toArray());
        return redirect()->back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriBarang $kategori): RedirectResponse {
        if ($kategori->barang()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang.');
        }
        ActivityLog::catat('Hapus Kategori', $kategori, $kategori->toArray(), []);
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}
