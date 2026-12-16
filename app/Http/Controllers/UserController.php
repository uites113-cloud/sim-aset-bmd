<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'operator'])]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:255', 'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,operator,viewer', 'password' => 'required|string|min:8',
        ]);
        User::create($d);
        return redirect()->route('users.index')->with('ok', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $r, User $user)
    {
        $d = $r->validate([
            'name' => 'required|string|max:255', 'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => 'required|in:admin,operator,viewer', 'password' => 'nullable|string|min:8',
        ]);
        if (empty($d['password'])) unset($d['password']);
        if ($user->id === auth()->id() && $d['role'] !== 'admin') {
            return back()->with('err', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
        }
        $user->update($d);
        return redirect()->route('users.index')->with('ok', 'Pengguna diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('err', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('ok', 'Pengguna dihapus.');
    }
}
