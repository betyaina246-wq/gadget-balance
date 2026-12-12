<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Laporan Perkembangan Anak
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-bold text-lg mb-4">
                    Pilih Pasien
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">No.</th>
                                <th class="p-3">Kode Pasien</th>
                                <th class="p-3">Nama Pasien</th>
                                <th class="p-3">Usia</th>
                                <th class="p-3">Orang Tua</th>
                                <th class="p-3">Jumlah Asesmen</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($patients as $patient)
                                <tr class="border-b">
                                    <td class="p-3">{{ $loop->iteration }}</td>
                                    <td class="p-3">{{ $patient->patient_code }}</td>
                                    <td class="p-3 font-semibold">
                                        {{ $patient->pseudonym }}
                                    </td>
                                    <td class="p-3">{{ $patient->age }} tahun</td>
                                    <td class="p-3">
                                        {{ $patient->parent?->name ?? '-' }}
                                    </td>
                                    <td class="p-3">
                                        {{ $patient->assessments_count }}
                                    </td>
                                    <td class="p-3">
                                        <a href="{{ route('nurse.reports.show', $patient) }}"
                                            class="text-blue-600 font-semibold">
                                            Lihat Laporan
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center">
                                        Belum ada data pasien.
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