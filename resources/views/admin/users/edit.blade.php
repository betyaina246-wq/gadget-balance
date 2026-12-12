<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pengguna
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Nama Lengkap</label>
                        <input type="text" name="name"
                            value="{{ old('name', $user->name) }}"
                            class="w-full border-gray-300 rounded-md" required>
                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $user->email) }}"
                            class="w-full border-gray-300 rounded-md" required>
                        @error('email')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Role Pengguna</label>
                        <select name="role" class="w-full border-gray-300 rounded-md" required>
                            @foreach (['admin', 'parent', 'nurse', 'pharmacy', 'ars'] as $role)
                                <option value="{{ $role }}"
                                    {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Password Baru (Opsional)
                        </label>
                        <input type="password" name="password"
                            class="w-full border-gray-300 rounded-md">
                        <p class="text-sm text-gray-500 mt-1">
                            Kosongkan jika tidak ingin mengganti password.
                        </p>
                        @error('password')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" name="password_confirmation"
                            class="w-full border-gray-300 rounded-md">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2 rounded">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.users.index') }}"
                            class="bg-gray-300 text-gray-800 px-5 py-2 rounded">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>