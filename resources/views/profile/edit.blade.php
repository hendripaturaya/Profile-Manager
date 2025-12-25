<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Edit Profil
        </h2>

        {{-- STATUS --}}
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('profile.update') }}"
              enctype="multipart/form-data"
              class="bg-white shadow rounded-lg p-6 space-y-5">

            @csrf
            @method('PATCH')

            {{-- ================= NAMA ================= --}}
            <div>
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="nama"
                       value="{{ old('nama', $user->nama) }}"
                       class="w-full mt-1 rounded border-gray-300">
            </div>

            {{-- ================= TANGGAL LAHIR ================= --}}
            <div>
                <label class="block text-sm font-medium">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                       value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}"
                       class="w-full mt-1 rounded border-gray-300">
            </div>

            {{-- ================= PEKERJAAN ================= --}}
            <div>
                <label class="block text-sm font-medium">Pekerjaan</label>
                <input type="text" name="pekerjaan"
                       value="{{ old('pekerjaan', $user->pekerjaan) }}"
                       class="w-full mt-1 rounded border-gray-300">
            </div>

            {{-- ================= KOTA ================= --}}
            <div>
                <label class="block text-sm font-medium">Kota</label>
                <input type="text" name="kota"
                       value="{{ old('kota', $user->kota) }}"
                       class="w-full mt-1 rounded border-gray-300">
            </div>

            {{-- ================= BIO ================= --}}
            <div>
                <label class="block text-sm font-medium">Bio</label>
                <textarea name="bio_profil"
                          rows="3"
                          class="w-full mt-1 rounded border-gray-300">{{ old('bio_profil', $user->bio_profil) }}</textarea>
            </div>

            {{-- ================= FOTO PROFIL ================= --}}
            <div>
                <label class="block text-sm font-medium">Foto Profil</label>

                @if($user->gambar_profil)
                    <img src="{{ asset('storage/uploads/'.$user->gambar_profil) }}"
                         class="w-20 h-20 rounded-full mb-2 border">
                @endif

                <input type="file" name="gambar_profil">
            </div>

            {{-- ================= BACKGROUND PROFIL ================= --}}
            <div>
                <label class="block text-sm font-medium mb-2">
                    Background Profil
                </label>

                {{-- INPUT HIDDEN (WAJIB!) --}}
                <input type="hidden"
                       name="background_profil"
                       id="background_profil"
                       value="{{ old('background_profil', $user->background_profil ?? 1) }}">

                <div class="grid grid-cols-4 gap-3">
                    @for ($i = 1; $i <= 12; $i++)
                        <div
                            onclick="selectBg({{ $i }})"
                            id="bg-{{ $i }}"
                            class="cursor-pointer rounded-lg overflow-hidden border-2
                                {{ ($user->background_profil ?? 1) == $i
                                    ? 'border-indigo-600'
                                    : 'border-transparent' }}"
                        >
                            <img src="{{ asset('img/backgrounds/'.$i.'.jpg') }}"
                                 class="h-24 w-full object-cover">
                        </div>
                    @endfor
                </div>
            </div>

            {{-- ================= BUTTON ================= --}}
            <div class="pt-4">
                <button
                    type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

    {{-- ================= SCRIPT ================= --}}
    <script>
        function selectBg(id) {
            document.getElementById('background_profil').value = id;

            for (let i = 1; i <= 12; i++) {
                document.getElementById('bg-' + i)
                    .classList.remove('border-indigo-600');
                document.getElementById('bg-' + i)
                    .classList.add('border-transparent');
            }

            document.getElementById('bg-' + id)
                .classList.remove('border-transparent');
            document.getElementById('bg-' + id)
                .classList.add('border-indigo-600');
        }
    </script>
</x-app-layout>
