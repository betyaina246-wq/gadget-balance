<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Gadget Balance
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome -->
            <div class="bg-blue-900 rounded-xl p-6 text-white mb-8">
                <p class="text-blue-200 text-sm">
                    GADGET BALANCE
                </p>

                <h1 class="text-2xl font-bold mt-2">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h1>

                <p class="text-blue-100 mt-2">
                    Pantau penggunaan gadget dan perkembangan anak
                    melalui satu sistem terpadu.
                </p>
            </div>

            <!-- Summary -->
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Ringkasan Sistem
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Profil Anak</p>
                    <h2 class="text-2xl font-bold text-blue-900 mt-2">
                        Belum tersedia
                    </h2>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Data Screen Time</p>
                    <h2 class="text-2xl font-bold text-blue-900 mt-2">
                        Belum tersedia
                    </h2>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Catatan Tidur</p>
                    <h2 class="text-2xl font-bold text-blue-900 mt-2">
                        Belum tersedia
                    </h2>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Evaluasi</p>
                    <h2 class="text-2xl font-bold text-blue-900 mt-2">
                        Belum tersedia
                    </h2>
                </div>

            </div>

            <!-- Monitoring -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-8">

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-lg">
                        Pemantauan Penggunaan Gadget
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Grafik durasi penggunaan gadget akan
                        ditampilkan setelah data tersedia.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-lg">
                        Informasi Aktivitas
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Informasi tidur, suasana hati, dan perilaku
                        anak akan ditampilkan di bagian ini.
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>