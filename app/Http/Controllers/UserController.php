<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Role;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller {
    public function index(): View {
        $users = User::with('role')->latest()->paginate(15);
        $roles = Role::all();
        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'telepon' => 'nullable|string|max:20',
        ]);
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        ActivityLog::catat('Tambah User', $user, [], $user->toArray());
        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role_id' => 'required|exists:roles,id',
            'telepon' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'password' => 'nullable|min:8|confirmed',
        ]);
        $dataLama = $user->toArray();
        if ($validated['password'] ?? null) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        $validated['is_active'] = $request->boolean('is_active');
        $user->update($validated);
        ActivityLog::catat('Update User', $user, $dataLama, $user->toArray());
        return redirect()->back()->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        ActivityLog::catat('Hapus User', $user, $user->toArray(), []);
        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    public function profile(): View {
        return view('users.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ]);
        if ($request->hasFile('foto')) {
            if ($user->foto) Storage::disk('public')->delete($user->foto);
            $validated['foto'] = $request->file('foto')->store('users', 'public');
        }
        if ($validated['password'] ?? null) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        $user->update($validated);
        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
