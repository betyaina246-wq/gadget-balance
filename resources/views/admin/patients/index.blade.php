<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Data Anak
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-semibold">
                        Daftar Anak Terdaftar
                    </h3>

                    <a href="{{ route('admin.patients.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Data Anak
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3">No.</th>
                                <th class="border p-3">Kode Anak</th>
                                <th class="border p-3">Nama Samaran</th>
                                <th class="border p-3">Usia</th>
                                <th class="border p-3">Orang Tua</th>
                                <th class="border p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($patients as $patient)
                                <tr>
                                    <td class="border p-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $patient->patient_code }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $patient->pseudonym }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        {{ $patient->age }} tahun
                                    </td>

                                    <td class="border p-3">
                                        {{ $patient->parent->name ?? 'Belum ditentukan' }}
                                    </td>

                                    <td class="border p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.patients.edit', $patient->id) }}"
                                            class="px-3 py-1 bg-yellow-500 text-white rounded">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.patients.destroy', $patient->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data anak ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border p-5 text-center text-gray-500">
                                        Belum ada data anak.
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