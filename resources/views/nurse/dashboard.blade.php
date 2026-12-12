<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Perawat
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-blue-900 rounded-xl p-6 text-white mb-8">
                <p class="text-blue-200 text-sm">
                    GADGET BALANCE
                </p>

                <h1 class="text-2xl font-bold mt-2">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 text-blue-100">
                    Kelola asesmen, pemantauan, dan evaluasi
                    kesehatan anak.
                </p>
            </div>

            <h3 class="font-bold text-lg text-gray-800 mb-4">
                Menu Keperawatan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <a href="{{ route('nurse.monitoring.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Data Pemantauan Anak
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Tinjau catatan penggunaan gadget, tidur, dan perilaku anak.
                    </p>
                </a>

                <a href="{{ route('nurse.assessments.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Asesmen Anak
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Catat hasil asesmen awal dan kondisi anak.
                    </p>
                </a>

                <a href="{{ route('nurse.reports.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Laporan dan Evaluasi
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Lihat laporan perkembangan dan unduh PDF.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>