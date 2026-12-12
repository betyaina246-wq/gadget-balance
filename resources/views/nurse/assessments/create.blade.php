<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Buat Assessment Anak
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('nurse.assessments.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Pilih Anak</label>
                        <select name="patient_id"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>
                            <option value="">-- Pilih Anak --</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->pseudonym }} ({{ $patient->age }} tahun)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Tanggal Assessment</label>
                        <input type="date"
                               name="assessment_date"
                               value="{{ old('assessment_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Jenis Asesmen</label>

                        <select name="assessment_type"
                            class="w-full border-gray-300 rounded mt-1" required>

                            <option value="baseline"
                                @selected(old('assessment_type') == 'baseline')>
                                Baseline (Pengukuran Awal)
                            </option>

                            @for($i = 1; $i <= 10; $i++)
                                <option value="implementation_{{ $i }}"
                                    @selected(old('assessment_type') == 'implementation_'.$i)>
                                    Implementasi {{ $i }}
                                </option>
                            @endfor

                            <option value="final_evaluation"
                                @selected(old('assessment_type') == 'final_evaluation')>
                                Evaluasi Akhir
                            </option>
                        </select>

                        @error('assessment_type')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Hasil Pengkajian</label>
                        <textarea name="findings"
                                  rows="4"
                                  maxlength="5000"
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Tuliskan hasil pengamatan dan pengkajian anak..."
                                  required>{{ old('findings') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Rekomendasi</label>
                        <textarea name="recommendations"
                                  rows="4"
                                  maxlength="5000"
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Tuliskan rekomendasi intervensi...">{{ old('recommendations') }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">Evaluasi</label>
                        <textarea name="evaluation"
                                  rows="4"
                                  maxlength="5000"
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Tuliskan evaluasi jika sudah dilakukan...">{{ old('evaluation') }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded">
                            Simpan Assessment
                        </button>

                        <a href="{{ route('nurse.assessments.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>