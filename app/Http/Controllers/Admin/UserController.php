<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->whereIn('role', ['masyarakat', 'petugas'])
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')->toString()))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->toString().'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', $search)->orWhere('phone', 'like', $search)->orWhere('email', 'like', $search);
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['managedUser' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'address' => $validated['address'] ?? null,
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        abort_unless(in_array($user->role, ['masyarakat', 'petugas'], true), 404);

        return view('admin.users.form', ['managedUser' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless(in_array($user->role, ['masyarakat', 'petugas'], true), 404);
        $validated = $request->validate($this->rules($user, false));

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'address' => $validated['address'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);
        if (filled($validated['password'] ?? null)) {
            $user->password = $validated['password'];
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless(in_array($user->role, ['masyarakat', 'petugas'], true), 404);
        $user->update(['is_active' => false]);

        return back()->with('status', 'Akun dinonaktifkan tanpa menghapus riwayatnya.');
    }

    private function rules(?User $user = null, bool $passwordRequired = true): array
    {
        $emailRule = Rule::unique('users', 'email');
        $phoneRule = Rule::unique('users', 'phone');
        if ($user) {
            $emailRule->ignore($user);
            $phoneRule->ignore($user);
        }

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150', $emailRule],
            'phone' => ['nullable', 'string', 'max:20', $phoneRule],
            'role' => ['required', Rule::in(['masyarakat', 'petugas'])],
            'address' => ['nullable', 'string', 'max:2000'],
            'password' => [$passwordRequired ? 'required' : 'nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
