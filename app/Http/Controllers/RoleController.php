<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RoleController extends Controller
{
    // List semua user & role
    public function index()
    {
        $users = User::all();
        return view('role.roledashboard', compact('users'));
    }

    // Form create role
    public function create()
    {
        $roles = ['member','editor','admin'];
        return view('role.tambah', compact('roles'));
    }

    // Store role baru
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:member,editor,admin',
        ]);

        $user = User::find($request->user_id);
        $user->role = $request->role;
        $user->save();

        return redirect()->route('roles.index')->with('success', 'Role berhasil diubah');
    }

    // Form edit role
    public function edit(User $role)
    {
        $roles = ['member','editor','admin'];
        return view('role.tambah', compact('role','roles'));
    }

    // Update role
    public function update(Request $request, User $role)
    {
        $request->validate([
            'role' => 'required|in:member,editor,admin',
        ]);

        $role->role = $request->role;
        $role->save();

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui');
    }
    public function destroy(User $role)
    {
        // Hapus profile terkait dulu
        if ($role->profile) {
            $role->profile->delete();
        }
    
        // Baru hapus user
        $role->delete();
    
        return redirect()->route('roles.index')->with('success', 'User berhasil dihapus');
    }
    
    
}
