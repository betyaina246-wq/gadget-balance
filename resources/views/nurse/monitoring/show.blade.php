<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Monitoring Pasien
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

                <a href="{{ route('nurse.monitoring.index') }}"
                    class="inline-block mt-4 text-blue-600">
                    ← Kembali ke Dashboard
                </a>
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
                                {{ $log->device_type }} - {{ $log->activity }}
                            </p>

                            @if($log->notes)
                                <p class="text-sm mt-1">{{ $log->notes }}</p>
                            @endif
                        </div>
                    @empty
                        <p>Belum ada catatan penggunaan gadget.</p>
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

                            <p class="text-sm text-gray-500">
                                Tidur: {{ substr($log->sleep_start, 0, 5) }}
                                | Bangun: {{ substr($log->wake_up, 0, 5) }}
                            </p>

                            @if($log->notes)
                                <p class="text-sm mt-1">{{ $log->notes }}</p>
                            @endif
                        </div>
                    @empty
                        <p>Belum ada catatan tidur.</p>
                    @endforelse
                </div>

                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="font-bold text-lg mb-4">
                        Riwayat Suasana Hati
                    </h3>

                    @forelse($moodLogs as $log)
                        <div class="border-b py-3">
                            <p class="font-semibold">
                                {{ $log->log_date->format('d-m-Y') }}
                                — {{ $log->mood }}
                            </p>

                            <p class="text-sm mt-1">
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

                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="font-bold text-lg mb-4">
                        Riwayat Asesmen Perawat
                    </h3>

                    @forelse($assessments as $assessment)
                        <div class="border-b py-3">
                            <p class="font-semibold">
                                {{ $assessment->assessment_date->format('d-m-Y') }}
                            </p>

                            <p class="text-sm text-blue-600">
                                {{ ucfirst(str_replace('_', ' ', $assessment->assessment_type)) }}
                            </p>

                            <p class="mt-2">
                                {{ $assessment->findings }}
                            </p>

                            @if($assessment->recommendations)
                                <p class="text-sm mt-2">
                                    Rekomendasi: {{ $assessment->recommendations }}
                                </p>
                            @endif

                            @if($assessment->evaluation)
                                <p class="text-sm mt-2">
                                    Evaluasi: {{ $assessment->evaluation }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <p>Belum ada asesmen perawat.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>