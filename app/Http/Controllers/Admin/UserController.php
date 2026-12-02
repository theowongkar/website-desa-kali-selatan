<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        // Validasi Input
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
            'role' => [
                'nullable',
                'in:Super Admin,Admin,Operator',
            ],
            'status' => [
                'nullable',
                'in:0,1',
            ],
            'start_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);

        // Judul Halaman
        $title = 'Data Pengguna';

        // Data Pengguna
        $users = User::query()
            ->when(! empty($validated['search']), function ($query) use ($validated) {
                $search = trim($validated['search']);
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(! empty($validated['role']), function ($query) use ($validated) {
                $query->where('role', $validated['role']);
            })
            ->when(
                isset($validated['status']) && $validated['status'] !== '',
                function ($query) use ($validated) {
                    $query->where('status', $validated['status']);
                }
            )
            ->when(! empty($validated['start_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '>=', $validated['start_date']);
            })
            ->when(! empty($validated['end_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '<=', $validated['end_date']);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // AJAX Response
        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'pages.admin.users.partials.list',
                    compact('users')
                )->render(),
            ]);
        }

        return view('pages.admin.users.index', compact('title', 'users'));
    }

    public function create()
    {
        Gate::authorize('create', User::class);

        // Judul Halaman
        $title = 'Tambah Data Pengguna';

        return view('pages.admin.users.create', compact('title'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', User::class);

        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'role' => [
                'required',
                'in:Super Admin,Admin,Operator',
            ],
            'status' => [
                'required',
                'boolean',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Hash Password
        $validated['password'] = Hash::make($validated['password']);

        // Simpan Data
        User::create($validated);

        return redirect()->route('admin.user.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        // Judul Halaman
        $title = 'Edit Data Pengguna';

        return view('pages.admin.users.edit', compact('title', 'user'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => [
                'required',
                'in:Super Admin,Admin,Operator',
            ],
            'status' => [
                'required',
                'boolean',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Periksa Apakah Password Diubah
        $passwordChanged = ! empty($validated['password']);
        if (! $passwordChanged) {
            unset($validated['password']);
        }

        // Update Data User
        $user->update($validated);

        // Logout User Jika Password Berubah
        if ($passwordChanged) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return redirect()->route('admin.user.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        // Cek Postingan
        if ($user->posts()->exists()) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki postingan.');
        }

        // Hapus Pengguna
        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
