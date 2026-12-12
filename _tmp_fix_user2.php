<?php
$p = 'app/Http/Controllers/Admin/UserController.php';
$c = file_get_contents($p);
$old = "    public function destroy(string \$id)
    {
        \$user = User::findOrFail(\$id);

        // Admin tidak boleh menghapus akun sendiri
        if (\$user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        \$user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }";
if (strpos($c, $old) === false) {
    fwrite(STDERR, "NO\n");
    exit(1);
}
$new = "    public function destroy(string \$id)
    {
        \$user = User::findOrFail(\$id);

        if (\$user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if (\$user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Minimal harus ada satu akun admin dalam sistem.');
        }

        \$user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }";
$c = str_replace($old, $new, $c);
file_put_contents($p, $c);
echo "OK\n";
