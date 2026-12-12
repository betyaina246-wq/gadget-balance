<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Materi Edukasi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-xl p-6">

                <form method="POST"
                    action="{{ route('pharmacy.education.store') }}"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Judul Materi</label>

                        <input type="text"
                            name="title"
                            value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-lg mt-1"
                            placeholder="Contoh: Panduan Penggunaan Gadget Sehat"
                            required>

                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Kategori</label>

                        <select name="category"
                            class="w-full border-gray-300 rounded-lg mt-1"
                            required>

                            <option value="">Pilih kategori</option>
                            <option value="Penggunaan Gadget">Penggunaan Gadget</option>
                            <option value="Pola Tidur">Pola Tidur</option>
                            <option value="Kesehatan Anak">Kesehatan Anak</option>
                            <option value="Edukasi Orang Tua">Edukasi Orang Tua</option>
                        </select>

                        @error('category')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium">
                            Isi Materi (Opsional jika mengunggah file)
                        </label>

                        <textarea name="content"
                            rows="6"
                            class="w-full border-gray-300 rounded-lg mt-1"
                            placeholder="Tuliskan penjelasan materi di sini...">{{ old('content') }}</textarea>

                        @error('content')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5 border-2 border-dashed border-blue-300 rounded-xl p-6 bg-blue-50">

                        <div class="text-center">
                            <div class="text-4xl mb-2">📁</div>

                            <h3 class="font-semibold text-gray-800">
                                Upload File Materi
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                PDF, Word, PowerPoint, JPG, atau PNG
                            </p>

                            <p class="text-xs text-gray-500">
                                Maksimal ukuran file 20 MB
                            </p>

                            <input type="file"
                                name="file"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                                class="block w-full mt-4 text-sm text-gray-600">

                            @error('file')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium">
                            Materi Ditujukan Kepada
                        </label>

                        <select name="target_audience"
                            class="w-full border-gray-300 rounded-lg mt-1"
                            required>

                            <option value="parent">Orang Tua</option>
                            <option value="all">Semua Pengguna</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                name="is_published"
                                value="1">

                            <span>Publikasikan materi sekarang</span>
                        </label>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                            Simpan Materi
                        </button>

                        <a href="{{ route('pharmacy.education.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>