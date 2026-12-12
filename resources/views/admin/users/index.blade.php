<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">
                        Daftar Akun Pengguna
                    </h3>

                    <a href="{{ route('admin.users.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        + Tambah Pengguna
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3">No</th>
                                <th class="border p-3">Nama</th>
                                <th class="border p-3">Email</th>
                                <th class="border p-3">Role</th>
                                <th class="border p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td class="border p-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $user->name }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $user->email }}
                                    </td>

                                    <td class="border p-3">
                                        {{ ucfirst($user->role) }}
                                    </td>

                                    <td class="border p-3">
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                           class="text-blue-600">
                                            Edit
                                        </a>
                                    </td>
                                    <td class="border p-3">
                                        <div class="flex gap-3 items-center">

                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                            class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            @if ($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-600 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border p-3 text-center">
                                        Belum ada pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>