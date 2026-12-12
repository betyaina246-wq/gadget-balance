<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Orang Tua
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-blue-900 rounded-xl p-6 text-white mb-8">
                <p class="text-blue-200 text-sm">
                    GADGET BALANCE
                </p>

                <h1 class="text-2xl font-bold mt-2">
                    Halo, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 text-blue-100">
                    Pantau dan dampingi penggunaan gadget anak
                    agar lebih sehat dan seimbang.
                </p>
            </div>

            <h3 class="font-bold text-lg text-gray-800 mb-4">
                Menu Pemantauan Anak
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <a href="{{ route('parent.screen-time.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Screen Time
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Catat durasi dan aktivitas penggunaan gadget anak.
                    </p>
                </a>

                <a href="{{ route('parent.sleep.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Catatan Tidur
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Catat waktu tidur dan bangun anak.
                    </p>
                </a>

                <a href="{{ route('parent.mood.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Suasana Hati dan Perilaku
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Catat suasana hati dan perilaku anak sehari-hari.
                    </p>
                </a>

                <a href="{{ route('parent.monitoring.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Perkembangan Anak
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Lihat ringkasan hasil pemantauan anak.
                    </p>
                </a>

                <a href="{{ route('parent.education.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition block">
                    <h4 class="font-bold text-blue-900">
                        Edukasi
                    </h4>
                    <p class="text-gray-500 text-sm mt-2">
                        Akses materi edukasi untuk orang tua.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>