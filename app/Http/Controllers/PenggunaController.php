<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PenggunaController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);
        return view('pengguna.index', compact('users'));
    }

    public function create() { return view('pengguna.create'); }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'role'     => 'required|in:admin,operator,siswa',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $v['password'] = Hash::make($v['password']);
        User::create($v);
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna) { return view('pengguna.edit', compact('pengguna')); }

    public function update(Request $request, User $pengguna)
    {
        $v = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$pengguna->id,
            'role'  => 'required|in:admin,operator,siswa',
        ]);
        if ($request->filled('password')) {
            $request->validate(['password' => ['confirmed', Rules\Password::defaults()]]);
            $v['password'] = Hash::make($request->password);
        }
        $pengguna->update($v);
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->id === auth()->id())
            return back()->with('error', 'Tidak bisa hapus akun sendiri.');
        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}