
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Materi Edukasi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-100 text-red-700 p-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                    action="{{ route('pharmacy.education.update', $educationContent) }}"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Judul Materi</label>
                        <input type="text" name="title"
                            value="{{ old('title', $educationContent->title) }}"
                            class="w-full border-gray-300 rounded-lg"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Kategori</label>
                        <input type="text" name="category"
                            value="{{ old('category', $educationContent->category) }}"
                            class="w-full border-gray-300 rounded-lg"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Isi Materi</label>
                        <textarea name="content" rows="6"
                            class="w-full border-gray-300 rounded-lg"
                            placeholder="Tuliskan materi di sini (boleh dikosongkan jika menggunakan file)">{{ old('content', $educationContent->content) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            File Materi Baru (Opsional)
                        </label>

                        @if ($educationContent->file_path)
                            <div class="mb-3 rounded-lg bg-blue-50 p-3">
                                <p class="text-sm text-gray-600">
                                    File saat ini:
                                    <strong>{{ $educationContent->file_name }}</strong>
                                </p>
                                <a href="{{ route('pharmacy.education.download', $educationContent) }}"
                                    class="text-blue-600 underline text-sm">
                                    Unduh file saat ini
                                </a>
                            </div>
                        @endif

                        <input type="file" name="file"
                            accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                            class="w-full border border-gray-300 rounded-lg p-2">

                        <p class="text-sm text-gray-500 mt-1">
                            Maksimal 20 MB. Kosongkan jika tidak ingin mengganti file.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Sasaran Pembaca</label>
                        <select name="target_audience"
                            class="w-full border-gray-300 rounded-lg" required>
                            <option value="parent"
                                {{ old('target_audience', $educationContent->target_audience) == 'parent' ? 'selected' : '' }}>
                                Orang Tua
                            </option>
                            <option value="all"
                                {{ old('target_audience', $educationContent->target_audience) == 'all' ? 'selected' : '' }}>
                                Semua Pengguna
                            </option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_published" value="1"
                                {{ old('is_published', $educationContent->is_published) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600">
                            <span class="ml-2">Terbitkan materi</span>
                        </label>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('pharmacy.education.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-lg">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
