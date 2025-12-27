<x-app-layout>
<div class="py-12 bg-slate-100 min-h-screen">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-6">
                Edit Profil User
            </h2>

            <div class="flex items-center gap-4 mb-6">
                <img src="{{ $user->gambar_profil
                    ? asset('storage/uploads/'.$user->gambar_profil)
                    : asset('img/default_profile.jpg') }}"
                    class="w-20 h-20 rounded-full border">

                <div>
                    <h3 class="font-semibold text-lg">{{ $user->nama }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('users.update', $user) }}"
                  enctype="multipart/form-data"
                  class="space-y-4">

                @csrf
                @method('PATCH')

                {{-- NAMA --}}
                <div>
                    <label class="text-sm font-medium">Nama</label>
                    <input type="text" name="nama"
                           value="{{ old('nama', $user->nama) }}"
                           class="w-full mt-1 rounded border-gray-300">
                </div>

                {{-- EMAIL (WAJIB) --}}
                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full mt-1 rounded border-gray-300">
                </div>

                {{-- PEKERJAAN --}}
                <div>
                    <label class="text-sm font-medium">Pekerjaan</label>
                    <input type="text" name="pekerjaan"
                           value="{{ old('pekerjaan', $user->pekerjaan) }}"
                           class="w-full mt-1 rounded border-gray-300">
                </div>

                {{-- KOTA --}}
                <div>
                    <label class="text-sm font-medium">Kota</label>
                    <input type="text" name="kota"
                           value="{{ old('kota', $user->kota) }}"
                           class="w-full mt-1 rounded border-gray-300">
                </div>

                {{-- BIO --}}
                <div>
                    <label class="text-sm font-medium">Bio</label>
                    <textarea name="bio_profil"
                              rows="3"
                              class="w-full mt-1 rounded border-gray-300">{{ old('bio_profil', $user->bio_profil) }}</textarea>
                </div>

                {{-- FOTO --}}
                <div>
                    <label class="text-sm font-medium">Foto Profil</label>
                    <input type="file" name="gambar_profil">
                </div>

                <div class="pt-4 flex gap-3">
                    <button class="px-5 py-2 bg-indigo-600 text-white rounded">
                        Simpan
                    </button>

                    <a href="{{ route('members.index') }}"
                       class="px-5 py-2 bg-gray-200 rounded">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
</x-app-layout>
