<?php
$p = __DIR__ . '/app/Http/Controllers/Admin/UserController.php';
$c = file_get_contents($p);
$pattern = '/public function update\\(Request \\$request, string \\$id\\)\\s*\\{.*?return redirect\\(\\)[\\s\\S]*?->with\\(\\\'success\\\', \\\'Data pengguna berhasil diperbarui\\.\\\'\\);\\s*\\}/s';
$replacement = "    public function update(Request \$request, string \$id)
    {
        \$user = User::findOrFail(\$id);

        \$validated = \$request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . \$user->id,
            'role' => 'required|in:admin,parent,nurse,pharmacy,ars',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (\$user->id === \$request->user()->id && \$validated['role'] !== 'admin') {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        if (\$user->role === 'admin' && \$validated['role'] !== 'admin') {
            if (User::where('role', 'admin')->count() <= 1) {
                return redirect()->route('admin.users.index')
                    ->with('error', 'Minimal harus ada satu akun admin dalam sistem.');
            }
        }

        \$user->name = \$validated['name'];
        \$user->email = \$validated['email'];
        \$user->role = \$validated['role'];

        if (!empty(\$validated['password'])) {
            \$user->password = Hash::make(\$validated['password']);
        }

        \$user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }";
$c2 = preg_replace($pattern, $replacement, $c, 1, $count);
if ($count === 0) {
    fwrite(STDERR, "NO_REPLACE\n");
    exit(1);
}
file_put_contents($p, $c2);
echo "OK\n";
