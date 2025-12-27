<x-app-layout>

<div class="py-12 bg-slate-100 min-h-screen">
    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-2xl font-bold mb-8 text-gray-800">
            Daftar Members
        </h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($users as $user)

                {{-- SEMBUNYIKAN ADMIN DARI LIST --}}
                @if($user->role === 'admin')
                    @continue
                @endif

                <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                    {{-- BACKGROUND --}}
                    <div class="h-32 bg-cover bg-center"
                         style="background-image: url('{{ asset(
                            'img/backgrounds/' . ($user->background_profil ?? 1) . '.jpg'
                         ) }}')">
                    </div>

                    {{-- CONTENT --}}
                    <div class="relative p-6 text-center">

                        {{-- AVATAR --}}
                        <img src="{{ $user->gambar_profil
                            ? asset('storage/uploads/'.$user->gambar_profil)
                            : asset('img/default_profile.jpg') }}"
                            class="w-20 h-20 rounded-full border-4 border-white shadow
                                   absolute left-1/2 -top-10 -translate-x-1/2 bg-white">

                        <div class="mt-12">

                            <h3 class="font-semibold text-lg text-gray-800">
                                {{ $user->nama }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $user->email }}
                            </p>

                            {{-- AKSI --}}
                            <div class="mt-4 flex justify-center gap-3">

                                {{-- LIHAT PROFIL --}}
                                <a href="{{ route('profile.user', $user) }}"
                                   class="px-4 py-2 bg-indigo-600 text-white text-sm rounded
                                          hover:bg-indigo-700 transition">
                                    Lihat Profil
                                </a>

                                {{-- HAPUS (ADMIN SAJA) --}}
                                @can('delete', $user)
                                    {{-- <form method="POST"
                                          action="{{ route('users.destroy', $user) }}"
                                          onsubmit="return confirm('Yakin hapus user ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="px-4 py-2 bg-red-600 text-white text-sm rounded
                                                       hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form> --}}
                                    <form method="POST"
                                            action="{{ route('users.destroy', $user) }}"
                                            class="delete-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="px-4 py-2 bg-red-600 text-white text-sm rounded
                                                    hover:bg-red-700 transition delete-btn"
                                                data-nama="{{ $user->nama }}">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                                @can('update', $user)
                                <a href="{{ route('users.edit', $user) }}"
                                class="px-4 py-2 bg-yellow-500 text-white text-sm rounded
                                        hover:bg-yellow-600 transition">
                                    Edit
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</div>
<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function () {
        const form = this.closest('form');
        const nama = this.dataset.nama;

        Swal.fire({
            title: 'Hapus User?',
            text: `User "${nama}" akan dihapus permanen`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

</x-app-layout>
