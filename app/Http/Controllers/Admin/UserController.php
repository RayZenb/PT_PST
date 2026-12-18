<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\IdCipher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($role, ['admin', 'editor'], true), fn ($query) => $query->where('role', $role))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['managedUser' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(string $token): View
    {
        $managedUser = IdCipher::findOrFail(User::class, $token);

        return view('admin.users.form', compact('managedUser'));
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $managedUser = IdCipher::findOrFail(User::class, $token);
        $validated = $this->validateUser($request, $managedUser);

        if (
            $managedUser->isAdmin()
            && $validated['role'] !== 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->with('error', 'Tidak dapat mengubah role karena minimal harus ada satu akun Admin aktif.');
        }

        $payload = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
        ];

        if (filled($validated['password'] ?? null)) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $managedUser->update($payload);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, string $token): RedirectResponse
    {
        $managedUser = IdCipher::findOrFail(User::class, $token);

        if ($request->user()->id === $managedUser->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($managedUser->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya akun Admin yang tersisa.');
        }

        $managedUser->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateUser(Request $request, ?User $existing = null): array
    {
        $passwordRules = [
            $existing ? 'nullable' : 'required',
            'string',
            'min:8',
            'confirmed',
            function (string $attribute, mixed $value, \Closure $fail): void {
                $password = (string) $value;
                if (! preg_match('/[A-Z]/', $password)) {
                    $fail('Kata sandi wajib mengandung minimal satu huruf kapital.');
                }
                if (! preg_match('/[0-9]/', $password)) {
                    $fail('Kata sandi wajib mengandung minimal satu angka.');
                }
                if (! preg_match('/[^A-Za-z0-9\s]/', $password)) {
                    $fail('Kata sandi wajib mengandung minimal satu simbol.');
                }
            },
        ];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($existing?->id),
            ],
            'role' => ['required', 'in:admin,editor'],
            'password' => $passwordRules,
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role pengguna hanya boleh Admin atau Editor.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);
    }
}
