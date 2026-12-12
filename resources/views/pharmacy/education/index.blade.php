
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Materi Edukasi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('pharmacy.education.create') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                + Tambah Materi
            </a>

            @if(session('success'))
                <div class="mt-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6">

                @forelse($educationContents as $item)

                    <div class="bg-white shadow rounded-xl p-6">

                        <div class="flex justify-between gap-3">
                            <div>
                                <p class="text-sm text-blue-600 font-semibold">
                                    {{ $item->category }}
                                </p>

                                <h3 class="text-lg font-bold mt-1">
                                    {{ $item->title }}
                                </h3>
                            </div>

                            @if($item->is_published)
                                <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full h-fit">
                                    Published
                                </span>
                            @else
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full h-fit">
                                    Draft
                                </span>
                            @endif
                        </div>

                        @if($item->content)
                            <p class="text-gray-600 text-sm mt-4 whitespace-pre-line">
                                {{ \Illuminate\Support\Str::limit($item->content, 180) }}
                            </p>
                        @endif

                        @if($item->file_path)
                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                <p class="text-sm font-semibold">
                                    📎 {{ $item->file_name }}
                                </p>

                                <a href="{{ route('pharmacy.education.download', $item) }}"
                                    class="text-blue-600 text-sm font-semibold">
                                    Download File
                                </a>
                            </div>
                        @endif

                        <div class="mt-4 text-xs text-gray-500">
                            Penulis: {{ $item->author?->name ?? 'Tim Farmasi' }}
                        </div>

                        <!-- Tombol Edit dan Hapus -->
                        <div class="mt-4 flex flex-wrap gap-2">

                            <a href="{{ route('pharmacy.education.edit', $item) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">
                                Edit Materi
                            </a>

                            <form action="{{ route('pharmacy.education.destroy', $item) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus materi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                                    Hapus Materi
                                </button>
                            </form>

                        </div>
                        <!-- Akhir tombol Edit dan Hapus -->

                    </div>

                @empty

                    <div class="bg-white shadow rounded-xl p-6 md:col-span-2">
                        Belum ada materi edukasi.
                    </div>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
