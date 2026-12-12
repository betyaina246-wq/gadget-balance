<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Assessment dan Evaluasi Anak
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
                    <h3 class="font-semibold text-lg">
                        Daftar Assessment
                    </h3>

                    <a href="{{ route('nurse.assessments.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded">
                        + Buat Assessment
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3">No.</th>
                                <th class="border p-3">Anak</th>
                                <th class="border p-3">Tanggal</th>
                                <th class="border p-3">Tahap</th>
                                <th class="border p-3">Perawat</th>
                                <th class="border p-3">Hasil Pengkajian</th>
                                <th class="border p-3">Rekomendasi</th>
                                <th class="border p-3">Evaluasi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($assessments as $assessment)
                                <tr>
                                    <td class="border p-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $assessment->patient->pseudonym ?? '-' }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $assessment->assessment_date->format('d-m-Y') }}
                                    </td>
                                    <td class="border p-3">
                                        {{ str_replace('_', ' ', ucfirst($assessment->assessment_type)) }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $assessment->assessor->name ?? '-' }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $assessment->findings }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $assessment->recommendations ?? '-' }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $assessment->evaluation ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="border p-5 text-center text-gray-500">
                                        Belum ada assessment.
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