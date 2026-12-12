<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Jadwal Kegiatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">

                <form method="POST" action="{{ route('ars.activities.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Nama Kegiatan</label>
                        <input type="text" name="title"
                            value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded mt-1" required>
                        @error('title')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Deskripsi</label>
                        <textarea name="description" rows="3"
                            class="w-full border-gray-300 rounded mt-1">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Tanggal Kegiatan</label>
                        <input type="date" name="activity_date"
                            value="{{ old('activity_date') }}"
                            class="w-full border-gray-300 rounded mt-1" required>
                        @error('activity_date')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium">Waktu Mulai</label>
                            <input type="time" name="start_time"
                                value="{{ old('start_time') }}"
                                class="w-full border-gray-300 rounded mt-1">
                        </div>

                        <div>
                            <label class="block font-medium">Waktu Selesai</label>
                            <input type="time" name="end_time"
                                value="{{ old('end_time') }}"
                                class="w-full border-gray-300 rounded mt-1">
                        </div>
                    </div>

                    <div class="mb-4">
                            <label class="block font-medium">Jenis Kegiatan</label>

                            <select name="activity_type"
                                class="w-full border-gray-300 rounded mt-1" required>

                                @for($i = 1; $i <= 10; $i++)
                                    <option value="implementation_{{ $i }}"
                                        @selected(old('activity_type', $activity->activity_type ?? '') == 'implementation_'.$i)>
                                        Implementasi {{ $i }}
                                    </option>
                                @endfor

                                <option value="other"
                                    @selected(old('activity_type', $activity->activity_type ?? '') == 'other')>
                                    Kegiatan Lain
                                </option>
                            </select>

                            @error('activity_type')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                    <div class="mb-5">
                        <label class="block font-medium">Lokasi</label>
                        <input type="text" name="location"
                            value="{{ old('location') }}"
                            class="w-full border-gray-300 rounded mt-1">
                    </div>

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Simpan Jadwal
                    </button>

                    <a href="{{ route('ars.activities.index') }}"
                        class="ml-2 text-gray-600">
                        Kembali
                    </a>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>