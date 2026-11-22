<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'branch_name' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
            'branch_name' => $validated['branch_name'] ?? 'bansud',
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== 'staff') {
            abort(403);
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== 'staff') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'branch_name' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'Staff account updated successfully.');
    }

    public function destroy(string $id)
    {
        abort(403, 'Account deletion is not enabled.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->role !== 'staff') {
            abort(403);
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Staff account status updated successfully.');
    }
}
