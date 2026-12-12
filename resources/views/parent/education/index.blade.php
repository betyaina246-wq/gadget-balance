<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Pusat Edukasi Kesehatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-800">
                    Materi untuk Orang Tua
                </h3>

                <p class="text-gray-500 mt-1">
                    Pelajari informasi dan panduan untuk mendampingi
                    anak menggunakan gadget secara sehat.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                @forelse($contents as $item)

                    <div class="bg-white shadow rounded-xl p-6">

                        <span class="inline-block bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
                            {{ $item->category }}
                        </span>

                        <h3 class="text-lg font-bold mt-3">
                            {{ $item->title }}
                        </h3>

                        @if($item->content)
                            <p class="text-gray-600 text-sm mt-3 whitespace-pre-line">
                                {{ $item->content }}
                            </p>
                        @endif

                        @if($item->file_path)
                            <div class="mt-5 p-4 border border-blue-200 bg-blue-50 rounded-lg">

                                <div class="flex items-center gap-3">
                                    <div class="text-3xl">📄</div>

                                    <div class="min-w-0">
                                        <p class="font-semibold text-sm">
                                            File Materi
                                        </p>

                                        <p class="text-xs text-gray-500 break-all">
                                            {{ $item->file_name }}
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ route('parent.education.download', $item) }}"
                                    class="inline-block mt-3 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg">
                                    Download Materi
                                </a>

                            </div>
                        @endif

                        <p class="text-xs text-gray-400 mt-4">
                            Penulis: {{ $item->author?->name ?? 'Tim Gadget Balance' }}
                        </p>

                    </div>

                @empty

                    <div class="bg-white shadow rounded-xl p-6 md:col-span-2">
                        Belum ada materi edukasi yang dipublikasikan.
                    </div>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>