<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        $users = User::when(in_array($role, ['admin', 'petani', 'pembeli']), fn ($q) => $q->where('role', $role))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'role'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => 'pembeli', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        User::create($this->validated($request, new User));

        return redirect()->route('admin.users.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);

        // Admin tidak boleh mengunci dirinya sendiri
        if ($user->id === $request->user()->id) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        if (Order::where('buyer_id', $user->id)->orWhere('seller_id', $user->id)->exists()) {
            return back()->withErrors(['user' => 'Akun punya riwayat transaksi. Nonaktifkan saja melalui tombol Edit.']);
        }

        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }

    private function validated(Request $request, User $user): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,petani,pembeli',
            'phone' => 'nullable|string|max:20',
            'farm_name' => 'nullable|string|max:100',
            'farm_location' => 'nullable|string|max:150',
            'password' => [$user->exists ? 'nullable' : 'required', Password::min(8)],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
