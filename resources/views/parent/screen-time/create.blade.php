<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Catatan Screen Time
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="mb-5">
                    <h3 class="font-semibold text-lg">
                        {{ $patient->pseudonym }}
                    </h3>
                    <p class="text-sm text-gray-600">
                        Usia: {{ $patient->age }} tahun
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('parent.screen-time.store') }}"
                      method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Tanggal Penggunaan
                        </label>
                        <input type="date"
                               name="log_date"
                               value="{{ old('log_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Durasi Penggunaan (menit)
                        </label>
                        <input type="number"
                               name="duration_minutes"
                               value="{{ old('duration_minutes') }}"
                               min="1"
                               max="1440"
                               placeholder="Contoh: 120"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>
                        <p class="text-sm text-gray-500 mt-1">
                            Contoh: 120 menit berarti 2 jam.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Jenis Perangkat
                        </label>
                        <select name="device_type"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>
                            <option value="">-- Pilih Perangkat --</option>
                            <option value="Smartphone" {{ old('device_type') == 'Smartphone' ? 'selected' : '' }}>
                                Smartphone
                            </option>
                            <option value="Tablet" {{ old('device_type') == 'Tablet' ? 'selected' : '' }}>
                                Tablet
                            </option>
                            <option value="Televisi" {{ old('device_type') == 'Televisi' ? 'selected' : '' }}>
                                Televisi
                            </option>
                            <option value="Laptop/Komputer" {{ old('device_type') == 'Laptop/Komputer' ? 'selected' : '' }}>
                                Laptop/Komputer
                            </option>
                            <option value="Lainnya" {{ old('device_type') == 'Lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Aktivitas Anak
                        </label>
                        <select name="activity"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>
                            <option value="">-- Pilih Aktivitas --</option>
                            <option value="Menonton video" {{ old('activity') == 'Menonton video' ? 'selected' : '' }}>
                                Menonton video
                            </option>
                            <option value="Bermain game" {{ old('activity') == 'Bermain game' ? 'selected' : '' }}>
                                Bermain game
                            </option>
                            <option value="Belajar" {{ old('activity') == 'Belajar' ? 'selected' : '' }}>
                                Belajar
                            </option>
                            <option value="Video call" {{ old('activity') == 'Video call' ? 'selected' : '' }}>
                                Video call
                            </option>
                            <option value="Lainnya" {{ old('activity') == 'Lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Catatan Tambahan (Opsional)
                        </label>
                        <textarea name="notes"
                                  rows="3"
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Contoh: Anak menonton video kartun.">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan Catatan
                        </button>

                        <a href="{{ route('parent.screen-time.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>