<?php
namespace App\Http\Controllers;
use App\Models\Cabang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CabangController extends Controller {
    public function index(Request $request): View {
        $cabang = Cabang::withCount('ruangDental')->orderBy('nama')->paginate(15)->withQueryString();
        return view('cabang.index', compact('cabang'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'alamat'  => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);
        $validated['kode'] = Cabang::generateKode();
        $cabang = Cabang::create($validated);
        ActivityLog::catat('Tambah Cabang', $cabang, [], $cabang->toArray());
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function update(Request $request, Cabang $cabang): RedirectResponse {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'alamat'    => 'nullable|string',
            'telepon'   => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);
        $dataLama = $cabang->toArray();
        $validated['is_active'] = $request->boolean('is_active');
        $cabang->update($validated);
        ActivityLog::catat('Update Cabang', $cabang, $dataLama, $cabang->toArray());
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Cabang $cabang): RedirectResponse {
        if ($cabang->ruangDental()->exists()) {
            return redirect()->route('cabang.index')->with('error', 'Cabang tidak dapat dihapus karena masih memiliki ruang dental.');
        }
        ActivityLog::catat('Hapus Cabang', $cabang, $cabang->toArray(), []);
        $cabang->delete();
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil dihapus.');
    }
}
