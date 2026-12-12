<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Monitoring Perawat
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-gray-500">Jumlah Pasien</p>
                    <h3 class="text-3xl font-bold text-blue-600">
                        {{ $patients->count() }}
                    </h3>
                </div>

                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-gray-500">Catatan Gadget</p>
                    <h3 class="text-3xl font-bold text-blue-600">
                        {{ $totalScreenLogs }}
                    </h3>
                </div>

                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-gray-500">Catatan Tidur</p>
                    <h3 class="text-3xl font-bold text-green-600">
                        {{ $totalSleepLogs }}
                    </h3>
                </div>

                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-gray-500">Total Asesmen</p>
                    <h3 class="text-3xl font-bold text-purple-600">
                        {{ $totalAssessments }}
                    </h3>
                </div>

            </div>

            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="font-bold text-lg mb-4">
                    Daftar Pasien
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">No.</th>
                                <th class="p-3">Kode Pasien</th>
                                <th class="p-3">Nama Pasien</th>
                                <th class="p-3">Usia</th>
                                <th class="p-3">Orang Tua</th>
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
                                    <td class="p-3">
                                        {{ $patient->age }} tahun
                                    </td>
                                    <td class="p-3">
                                        {{ $patient->parent?->name ?? '-' }}
                                    </td>
                                    <td class="p-3">
                                        <a href="{{ route('nurse.monitoring.show', $patient) }}"
                                            class="text-blue-600 font-semibold">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center">
                                        Belum ada data pasien.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-bold text-lg mb-4">
                    Asesmen Terbaru
                </h3>

                @forelse($latestAssessments as $assessment)
                    <div class="border-b py-3">
                        <p class="font-semibold">
                            {{ $assessment->patient->pseudonym }}
                        </p>

                        <p class="text-sm text-gray-500">
                            {{ $assessment->assessment_date->format('d-m-Y') }}
                            |
                            {{ ucfirst(str_replace('_', ' ', $assessment->assessment_type)) }}
                        </p>

                        <p class="mt-1">
                            {{ Str::limit($assessment->findings, 150) }}
                        </p>
                    </div>
                @empty
                    <p>Belum ada asesmen.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>