<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Monitoring Anak
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(!$patient)
                <div class="bg-white shadow rounded p-6">
                    <p>Belum ada data profil anak yang terhubung dengan akun ini.</p>
                </div>
            @else

                <div class="bg-white shadow rounded p-6 mb-6">
                    <h3 class="text-lg font-bold">
                        {{ $patient->pseudonym }}
                    </h3>
                    <p class="text-gray-500">
                        Kode pasien: {{ $patient->patient_code }}
                        | Usia: {{ $patient->age }} tahun
                    </p>
                    <p class="text-sm text-gray-500 mt-2">
                        Ringkasan data 7 hari terakhir
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                    <div class="bg-white shadow rounded p-6">
                        <p class="text-gray-500">Rata-rata penggunaan gadget per hari</p>
                        <h3 class="text-3xl font-bold text-blue-600 mt-2">
                            {{ intdiv($averageScreen, 60) }} jam
                            {{ $averageScreen % 60 }} menit
                        </h3>
                    </div>

                    <div class="bg-white shadow rounded p-6">
                        <p class="text-gray-500">Rata-rata durasi tidur per hari</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">
                            {{ intdiv($averageSleep, 60) }} jam
                            {{ $averageSleep % 60 }} menit
                        </h3>
                    </div>

                </div>

                <div class="bg-white shadow rounded p-6 mb-6">
                    <h3 class="font-bold text-lg mb-4">
                        Grafik Penggunaan Gadget
                    </h3>

                    @php
                        $maxScreen = max(1, ...$screenData);
                    @endphp

                    <div class="space-y-4">
                        @foreach($screenData as $index => $minutes)
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span>{{ $labels[$index] }}</span>
                                    <span>
                                        @if($screenHasData[$index])
                                            {{ intdiv($minutes, 60) }} jam {{ $minutes % 60 }} menit
                                        @else
                                            Belum ada data
                                        @endif
                                    </span>
                                </div>

                                <div class="w-full bg-gray-200 rounded-full h-4">
                                    <div
                                        class="bg-blue-500 h-4 rounded-full"
                                        style="width: {{ ($minutes / $maxScreen) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p class="text-xs text-gray-500 mt-4">
                        Batang menunjukkan perbandingan durasi penggunaan gadget
                        antarhari dalam periode yang ditampilkan.
                    </p>
                </div>

                <div class="bg-white shadow rounded p-6 mb-6">
                    <h3 class="font-bold text-lg mb-4">
                        Grafik Durasi Tidur
                    </h3>

                    @php
                        $maxSleep = max(1, ...$sleepData);
                    @endphp

                    <div class="space-y-4">
                        @foreach($sleepData as $index => $minutes)
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span>{{ $labels[$index] }}</span>
                                    <span>
                                        @if($sleepHasData[$index])
                                            {{ intdiv($minutes, 60) }} jam
                                            {{ $minutes % 60 }} menit
                                        @else
                                            Belum ada data
                                        @endif
                                    </span>
                                </div>

                                <div class="w-full bg-gray-200 rounded-full h-4">
                                    <div
                                        class="bg-green-500 h-4 rounded-full"
                                        style="width: {{ ($minutes / $maxSleep) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white shadow rounded p-6">
                    <h3 class="font-bold text-lg mb-4">
                        Catatan Suasana Hati dan Perilaku
                    </h3>

                    @forelse($moods as $mood)
                        <div class="border-b py-4">
                            <p class="font-semibold">
                                {{ $mood->log_date->format('d-m-Y') }}
                                — {{ $mood->mood }}
                            </p>

                            <p class="text-gray-700 mt-1">
                                {{ $mood->behavior ?? 'Tidak ada catatan perilaku.' }}
                            </p>

                            @if($mood->notes)
                                <p class="text-sm text-gray-500 mt-1">
                                    Catatan: {{ $mood->notes }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <p>Belum ada catatan suasana hati.</p>
                    @endforelse
                </div>

                <p class="text-xs text-gray-500 mt-4">
                    Ringkasan ini berdasarkan data yang dimasukkan secara manual.
                    Data yang kosong tidak dianggap sebagai durasi nol dalam
                    interpretasi kondisi anak.
                </p>

            @endif

        </div>
    </div>
</x-app-layout>