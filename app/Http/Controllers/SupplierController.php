<?php
namespace App\Http\Controllers;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller {
    public function index(): View {
        $supplier = Supplier::withCount('barang')->latest()->paginate(15);
        return view('supplier.index', compact('supplier'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak_person' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);
        $validated['kode'] = $this->generateKode();
        $supplier = Supplier::create($validated);
        ActivityLog::catat('Tambah Supplier', $supplier, [], $supplier->toArray());
        return redirect()->back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak_person' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $dataLama = $supplier->toArray();
        $supplier->update($validated);
        ActivityLog::catat('Update Supplier', $supplier, $dataLama, $supplier->toArray());
        return redirect()->back()->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse {
        if ($supplier->barang()->count() > 0 || $supplier->stokMasuk()->count() > 0) {
            return redirect()->back()->with('error', 'Supplier tidak dapat dihapus karena masih memiliki data terkait.');
        }
        ActivityLog::catat('Hapus Supplier', $supplier, $supplier->toArray(), []);
        $supplier->delete();
        return redirect()->back()->with('success', 'Supplier berhasil dihapus.');
    }

    private function generateKode(): string {
        $last = Supplier::latest()->first();
        $num = $last ? (int) substr($last->kode, 4) + 1 : 1;
        return 'SUP-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
