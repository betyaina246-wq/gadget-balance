<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Laporan Perkembangan Anak
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="text-xl font-bold">
                    {{ $patient->pseudonym }}
                </h3>

                <p class="text-gray-500 mt-2">
                    Kode: {{ $patient->patient_code }}
                    | Usia: {{ $patient->age }} tahun
                    | Orang tua: {{ $patient->parent?->name ?? '-' }}
                </p>

                <div class="flex flex-wrap gap-3 mt-4">

                    <a href="{{ route('nurse.reports.index') }}"
                        class="inline-block px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">
                        ← Kembali
                    </a>

                    <a href="{{ route('nurse.reports.pdf', $patient) }}"
                        class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Download PDF
                    </a>

                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="font-bold text-lg mb-4">
                    Perbandingan dengan Baseline
                </h3>

                @if($baseline)
                    <p class="text-sm text-gray-500 mb-3">
                        Asesmen awal:
                        {{ $baseline->assessment_date->format('d-m-Y') }}
                    </p>

                    <div class="mb-4">
                        <p class="font-semibold">Temuan awal</p>
                        <p class="text-gray-700 whitespace-pre-line">
                            {{ $baseline->findings }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <p class="font-semibold">Rekomendasi awal</p>
                        <p class="text-gray-700 whitespace-pre-line">
                            {{ $baseline->recommendations ?? 'Belum ada rekomendasi.' }}
                        </p>
                    </div>
                @else
                    <p class="text-gray-500">
                        Belum ada asesmen Baseline. Tambahkan asesmen awal
                        sebelum melakukan perbandingan perkembangan.
                    </p>
                @endif
            </div>

            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="font-bold text-lg mb-4">
                    Riwayat Seluruh Asesmen
                </h3>

                @forelse($assessments as $assessment)
                    <div class="border-b py-5">
                        <div class="flex flex-wrap justify-between gap-2">
                            <div>
                                <h4 class="font-bold">
                                    @if($assessment->assessment_type === 'baseline')
                                        Baseline
                                    @elseif($assessment->assessment_type === 'final_evaluation')
                                        Evaluasi Akhir
                                    @else
                                        {{ str_replace(
                                            '_',
                                            ' ',
                                            ucfirst($assessment->assessment_type)
                                        ) }}
                                    @endif
                                </h4>

                                <p class="text-sm text-gray-500">
                                    {{ $assessment->assessment_date->format('d-m-Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-3">
                            <p class="font-semibold">Temuan</p>
                            <p class="whitespace-pre-line">
                                {{ $assessment->findings }}
                            </p>
                        </div>

                        @if($assessment->recommendations)
                            <div class="mt-3">
                                <p class="font-semibold">Rekomendasi</p>
                                <p class="whitespace-pre-line">
                                    {{ $assessment->recommendations }}
                                </p>
                            </div>
                        @endif

                        @if($assessment->evaluation)
                            <div class="mt-3">
                                <p class="font-semibold">Evaluasi</p>
                                <p class="whitespace-pre-line">
                                    {{ $assessment->evaluation }}
                                </p>
                            </div>
                        @endif

                        <p class="text-xs text-gray-500 mt-3">
                            Pemeriksa:
                            {{ $assessment->assessor?->name ?? 'Tidak tercatat' }}
                        </p>
                    </div>
                @empty
                    <p>Belum ada asesmen yang tercatat.</p>
                @endforelse
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="font-bold text-lg mb-4">
                        Riwayat Penggunaan Gadget
                    </h3>

                    @forelse($screenLogs as $log)
                        <div class="border-b py-3">
                            <p class="font-semibold">
                                {{ $log->log_date->format('d-m-Y') }}
                            </p>

                            <p>
                                {{ intdiv($log->duration_minutes, 60) }} jam
                                {{ $log->duration_minutes % 60 }} menit
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $log->device_type }} — {{ $log->activity }}
                            </p>
                        </div>
                    @empty
                        <p>Belum ada data penggunaan gadget.</p>
                    @endforelse
                </div>

                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="font-bold text-lg mb-4">
                        Riwayat Tidur
                    </h3>

                    @forelse($sleepLogs as $log)
                        <div class="border-b py-3">
                            <p class="font-semibold">
                                {{ $log->log_date->format('d-m-Y') }}
                            </p>

                            <p>
                                {{ intdiv($log->duration_minutes, 60) }} jam
                                {{ $log->duration_minutes % 60 }} menit
                            </p>
                        </div>
                    @empty
                        <p>Belum ada data tidur.</p>
                    @endforelse
                </div>

                <div class="bg-white shadow rounded-xl p-6 lg:col-span-2">
                    <h3 class="font-bold text-lg mb-4">
                        Riwayat Suasana Hati dan Perilaku
                    </h3>

                    @forelse($moodLogs as $log)
                        <div class="border-b py-3">
                            <p class="font-semibold">
                                {{ $log->log_date->format('d-m-Y') }}
                                — {{ $log->mood }}
                            </p>

                            <p class="mt-1">
                                {{ $log->behavior ?? 'Tidak ada catatan perilaku.' }}
                            </p>

                            @if($log->notes)
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $log->notes }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <p>Belum ada catatan suasana hati.</p>
                    @endforelse
                </div>

            </div>

            <p class="text-xs text-gray-500 mt-5">
                Laporan disusun berdasarkan data yang tercatat dalam sistem.
                Perbandingan perkembangan harus mempertimbangkan tanggal,
                kelengkapan data, dan hasil pengamatan tenaga kesehatan.
                Laporan ini bukan diagnosis medis otomatis.
            </p>

        </div>
    </div>
</x-app-layout>