<x-app-layout>

    {{-- HERO / BANNER --}}
    <div class="relative h-72 bg-cover bg-center"
         style="background-image: url('{{ asset('img/dashboard-bg.jpg') }}')">

        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative z-10 h-full flex items-center">
            <div class="max-w-5xl mx-auto px-6 text-white">
                <h1 class="text-3xl font-bold">
                    Dashboard
                </h1>
                <p class="text-sm opacity-90">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="bg-slate-100 min-h-screen py-12">
        <div class="max-w-5xl mx-auto px-6 space-y-8">

            {{-- PROFILE CARD --}}
            <div class="bg-white shadow-xl rounded-xl p-6 flex items-center gap-6 -mt-24 relative z-20">

                <img src="{{ auth()->user()->gambar_profil
                    ? asset('storage/uploads/'.auth()->user()->gambar_profil)
                    : asset('img/default_profile.jpg') }}"
                    class="w-24 h-24 rounded-full border-4 border-white shadow">

                <div class="flex-1">
                    <h2 class="text-xl font-bold">
                        {{ auth()->user()->nama }}
                    </h2>
                    <p class="text-gray-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Edit Profil
                </a>
            </div>

            {{-- INFO --}}
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="font-semibold mb-2">Informasi Akun</h3>
                    <p>Email: {{ auth()->user()->email }}</p>
                </div>

                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 text-white p-6 rounded-xl shadow">
                    <h3 class="font-semibold mb-2">Selamat Datang</h3>
                    <p class="text-sm opacity-90">
                        Kelola profil dan lihat daftar member dengan mudah.
                    </p>

                    <a href="{{ route('members.index') }}"
                       class="inline-block mt-4 px-4 py-2 bg-white text-indigo-600 rounded-lg font-semibold">
                        Lihat Members
                    </a>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
