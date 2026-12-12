<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Riwayat Tidur Anak
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="mb-5">
                    <h3 class="text-lg font-semibold">
                        {{ $patient->pseudonym }}
                    </h3>
                    <p class="text-sm text-gray-600">
                        Usia: {{ $patient->age }} tahun
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-5">
                    <h3 class="font-semibold">
                        Catatan Tidur Anak
                    </h3>

                    <a href="{{ route('parent.sleep.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Catatan
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3">No.</th>
                                <th class="border p-3">Tanggal</th>
                                <th class="border p-3">Mulai Tidur</th>
                                <th class="border p-3">Jam Bangun</th>
                                <th class="border p-3">Durasi Tidur</th>
                                <th class="border p-3">Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td class="border p-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $log->log_date->format('d-m-Y') }}
                                    </td>

                                    <td class="border p-3">
                                        {{ substr($log->sleep_start, 0, 5) }}
                                    </td>

                                    <td class="border p-3">
                                        {{ substr($log->wake_up, 0, 5) }}
                                    </td>

                                    <td class="border p-3">
                                        {{ floor($log->duration_minutes / 60) }}
                                        jam
                                        {{ $log->duration_minutes % 60 }}
                                        menit
                                    </td>

                                    <td class="border p-3">
                                        {{ $log->notes ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="border p-5 text-center text-gray-500">
                                        Belum ada catatan tidur anak.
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