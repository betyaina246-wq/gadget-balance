<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Farmasi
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
                    Kelola informasi dan edukasi kesehatan
                    untuk mendukung kebiasaan digital anak yang sehat.
                </p>
            </div>

            <h3 class="font-bold text-lg text-gray-800 mb-4">
                Menu Farmasi
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <a href="{{ route('pharmacy.education.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Manajemen Edukasi
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Kelola materi edukasi kesehatan dan penggunaan gadget untuk orang tua.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>