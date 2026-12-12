<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Jadwal Kegiatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('ars.activities.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                + Tambah Jadwal
            </a>

            @if(session('success'))
                <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mt-6 bg-white shadow rounded p-6 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="p-3">No.</th>
                            <th class="p-3">Kegiatan</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Waktu</th>
                            <th class="p-3">Jenis</th>
                            <th class="p-3">Lokasi</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($activities as $activity)
                            <tr class="border-b">
                                <td class="p-3">{{ $loop->iteration }}</td>

                                <td class="p-3">
                                    <strong>{{ $activity->title }}</strong>
                                    <p class="text-gray-500">
                                        {{ $activity->description }}
                                    </p>
                                </td>

                                <td class="p-3">
                                    {{ $activity->activity_date->format('d-m-Y') }}
                                </td>

                                <td class="p-3">
                                    {{ $activity->start_time
                                        ? substr($activity->start_time, 0, 5)
                                        : '-' }}
                                    -
                                    {{ $activity->end_time
                                        ? substr($activity->end_time, 0, 5)
                                        : '-' }}
                                </td>

                                <td class="p-3">
                                    @if($activity->activity_type === 'other')
                                        Kegiatan Lain
                                    @else
                                        Implementasi {{ str_replace('implementation_', '', $activity->activity_type) }}
                                    @endif
                                </td>

                                <td class="p-3">{{ $activity->location ?? '-' }}</td>

                                <td class="p-3 whitespace-nowrap">
                                    <a href="{{ route('ars.activities.edit', $activity) }}"
                                       class="text-blue-600 mr-2">
                                        Edit
                                    </a>

                                    <form action="{{ route('ars.activities.destroy', $activity) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4 text-center">
                                    Belum ada jadwal kegiatan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>