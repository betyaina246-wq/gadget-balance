<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $users = User::orderBy('name')->get();

    return view('admin.users.index', compact('users'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('admin.users.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:parent,nurse,pharmacy,ars,admin',
        'password' => 'required|string|min:8|confirmed',
    ]);

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'role' => $validated['role'],
        'password' => Hash::make($validated['password']),
    ]);

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'Pengguna berhasil ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $user = User::findOrFail($id);

    return view('admin.users.edit', compact('user'));
}

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,parent,nurse,pharmacy,ars',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin') {
            if (User::where('role', 'admin')->count() <= 1) {
                return redirect()->route('admin.users.index')
                    ->with('error', 'Minimal harus ada satu akun admin dalam sistem.');
            }
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    
public function destroy(string $id)
{
    $user = User::findOrFail($id);

    // Admin tidak boleh menghapus akun sendiri
    if ($user->id === auth()->id()) {
        return redirect()
            ->route('admin.users.index')
            ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
    }

    $user->delete();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'Pengguna berhasil dihapus.');
}

}
