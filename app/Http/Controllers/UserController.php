<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Tenant\TenantContext;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $tenant = TenantContext::get();
        $users = User::where('tenant_id', $tenant?->id)->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $tenant = TenantContext::get();
        if ($tenant && !$tenant->canCreateUser()) {
            return redirect()->route('users.index')
                ->with('error', 'Batas jumlah user untuk paket Anda telah tercapai. Silakan upgrade paket langganan Anda.');
        }

        return view('users.create');
    }

    public function store(Request $request)
    {
        $tenant = TenantContext::get();
        if ($tenant && !$tenant->canCreateUser()) {
            return redirect()->route('users.index')
                ->with('error', 'Batas jumlah user untuk paket Anda telah tercapai. Silakan upgrade paket langganan Anda.');
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,kasir',
        ]);

        User::create([
            'tenant_id' => $tenant?->id,
            'name' => $request->name,
            'email' => $request->email,
            'email_verified_at' => now(),
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        $tenant = TenantContext::get();
        if ($tenant && $user->tenant_id !== $tenant->id) {
            abort(403);
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $tenant = TenantContext::get();
        if ($tenant && $user->tenant_id !== $tenant->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,kasir',
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only('name', 'email', 'role');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        $tenant = TenantContext::get();
        if ($tenant && $user->tenant_id !== $tenant->id) {
            abort(403);
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus diri sendiri!');
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki riwayat transaksi atau shift.');
        }

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}
