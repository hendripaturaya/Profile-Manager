<x-app-layout>

{{-- LARANG USER LIHAT PROFIL ADMIN --}}
@if($user->role === 'admin' && auth()->user()->role !== 'admin')
    <div class="py-20 text-center">
        <h2 class="text-xl font-semibold text-red-600">
            Profil ini tidak dapat diakses
        </h2>
    </div>
    @return
@endif

{{-- HEADER --}}
<div class="relative">
    <div class="h-64 bg-cover bg-center"
         style="background-image: url('{{ asset(
            'img/backgrounds/' . ($user->background_profil ?? 1) . '.jpg'
         ) }}')">
        <div class="absolute inset-0 bg-black/30"></div>
    </div>

    <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2">
        <img src="{{ $user->gambar_profil
            ? asset('storage/uploads/'.$user->gambar_profil)
            : asset('img/default_profile.jpg') }}"
            class="w-32 h-32 rounded-full border-4 border-white shadow-lg bg-white">
    </div>
</div>

{{-- CONTENT --}}
<div class="pt-24 pb-12 bg-slate-100 min-h-screen">
    <div class="max-w-3xl mx-auto px-4">

        <div class="bg-white shadow-lg rounded-xl p-6 text-center">

            <h2 class="text-2xl font-bold text-gray-800">
                {{ $user->nama }}
            </h2>

            <p class="text-gray-500">
                {{ $user->email }}
            </p>

            @if($user->bio_profil)
                <p class="mt-4 text-gray-700">
                    {{ $user->bio_profil }}
                </p>
            @endif

            <div class="mt-6 flex justify-center gap-4 text-gray-600">
                @if($user->pekerjaan) <span>{{ $user->pekerjaan }}</span> @endif
                @if($user->pekerjaan && $user->kota) <span>•</span> @endif
                @if($user->kota) <span>{{ $user->kota }}</span> @endif
            </div>

            <div class="mt-8 text-sm text-gray-400">
                Profil ini bersifat <strong>read-only</strong>
            </div>

        </div>

    </div>
</div>

</x-app-layout>
