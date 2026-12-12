<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Catatan Mood Anak
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="mb-5">
                    <h3 class="text-lg font-semibold">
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

                <form action="{{ route('parent.mood.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Tanggal Pengamatan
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
                            Suasana Hati Anak
                        </label>

                        <select name="mood"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>
                            <option value="">-- Pilih Mood --</option>

                            @foreach (['Senang', 'Sedih', 'Marah', 'Rewel', 'Tenang'] as $mood)
                                <option value="{{ $mood }}"
                                    {{ old('mood') == $mood ? 'selected' : '' }}>
                                    {{ $mood }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Perilaku Anak
                        </label>
                        <textarea name="behavior"
                                  rows="4"
                                  maxlength="1000"
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Contoh: Anak mudah marah ketika waktu menggunakan gadget dihentikan.">{{ old('behavior') }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Catatan Tambahan
                        </label>
                        <textarea name="notes"
                                  rows="3"
                                  maxlength="1000"
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Catatan tambahan dari orang tua (opsional).">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded">
                            Simpan Catatan
                        </button>

                        <a href="{{ route('parent.mood.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>