<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // Menampilkan daftar Pengguna
    public function users()
    {
        $role = Role::where('nama_role', 'Pengguna')->firstOrFail();

        $users = User::where('role_id', $role->id)
            ->latest()
            ->paginate(10);

        return view('superadmin.users.index', compact('users'));
    }

    // Menampilkan daftar Vendor
    public function vendors()
    {
        $role = Role::where('nama_role', 'Vendor')->firstOrFail();

        $users = User::where('role_id', $role->id)
            ->latest()
            ->paginate(10);

        return view('superadmin.vendors.index', compact('users'));
    }

    // Form tambah akun
    public function create(string $type)
    {
        abort_unless(in_array($type, ['pengguna', 'vendor']), 404);

        return view('superadmin.users.create', compact('type'));
    }

    // Menyimpan akun baru
    public function store(Request $request, string $type)
    {
        abort_unless(in_array($type, ['pengguna', 'vendor']), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $roleName = $type === 'vendor' ? 'Vendor' : 'Pengguna';
        $role = Role::where('nama_role', $roleName)->firstOrFail();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $role->id,
        ]);

        return redirect()
            ->route($type === 'vendor' ? 'superadmin.vendors.index' : 'superadmin.users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    // Form edit akun
    public function edit(User $user)
    {
        abort_unless(
            $user->role && in_array($user->role->nama_role, ['Pengguna', 'Vendor']),
            404
        );

        return view('superadmin.users.edit', compact('user'));
    }

    // Memperbarui akun
    public function update(Request $request, User $user)
    {
        abort_unless(
            $user->role && in_array($user->role->nama_role, ['Pengguna', 'Vendor']),
            404
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $route = $user->role->nama_role === 'Vendor'
            ? 'superadmin.vendors.index'
            : 'superadmin.users.index';

        return redirect()
            ->route($route)
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    // Menghapus akun dengan perlindungan data terkait
    public function destroy(User $user)
    {
        abort_unless(
            $user->role && in_array($user->role->nama_role, ['Pengguna', 'Vendor']),
            404
        );

        $hasOrders = $user->pemesanans()->exists();
        $hasClothes = $user->pakaians()->exists();
        $hasReturns = $user->pengembalianVendor()->exists();
        $hasProcessedOrders = $user->pesananDiproses()->exists();

        if ($hasOrders || $hasClothes || $hasReturns || $hasProcessedOrders) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena masih memiliki data transaksi atau pakaian terkait.'
            );
        }

        $route = $user->role->nama_role === 'Vendor'
            ? 'superadmin.vendors.index'
            : 'superadmin.users.index';

        $user->delete();

        return redirect()
            ->route($route)
            ->with('success', 'Akun berhasil dihapus.');
    }
}
