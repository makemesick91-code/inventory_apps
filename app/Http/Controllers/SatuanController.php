<?php
namespace App\Http\Controllers;
use App\Models\Satuan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SatuanController extends Controller {
    public function index(): View {
        $satuan = Satuan::withCount('barang')->latest()->paginate(15);
        return view('satuan.index', compact('satuan'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:satuan,nama',
            'singkatan' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
        ]);
        $satuan = Satuan::create($validated);
        ActivityLog::catat('Tambah Satuan', $satuan, [], $satuan->toArray());
        return redirect()->back()->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function update(Request $request, Satuan $satuan): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:satuan,nama,'.$satuan->id,
            'singkatan' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
        ]);
        $dataLama = $satuan->toArray();
        $satuan->update($validated);
        ActivityLog::catat('Update Satuan', $satuan, $dataLama, $satuan->toArray());
        return redirect()->back()->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Satuan $satuan): RedirectResponse {
        if ($satuan->barang()->count() > 0) {
            return redirect()->back()->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh barang.');
        }
        ActivityLog::catat('Hapus Satuan', $satuan, $satuan->toArray(), []);
        $satuan->delete();
        return redirect()->back()->with('success', 'Satuan berhasil dihapus.');
    }
}
