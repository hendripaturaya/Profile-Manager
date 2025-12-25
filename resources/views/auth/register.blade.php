<x-guest-layout>

    {{-- NAVBAR --}}
    <nav class="fixed top-0 w-full bg-gradient-to-r from-slate-900 to-slate-800 shadow z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <span class="text-white font-bold text-lg tracking-wide">
                Profile Manager
            </span>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('login') }}"
                   class="text-gray-300 hover:text-white transition">
                    Login
                </a>

                <span class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold">
                    Register
                </span>
            </div>
        </div>
    </nav>

    <div class="h-28"></div>

    {{-- CARD REGISTER --}}
    <div class="w-full max-w-md mx-auto bg-white shadow-xl rounded-xl p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Daftar Akun Baru
        </h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- NAMA --}}
            <div>
                <x-input-label for="nama" value="Nama Lengkap" />
                <x-text-input
                    id="nama"
                    class="block mt-1 w-full"
                    type="text"
                    name="nama"
                    :value="old('nama')"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('nama')" class="mt-2" />
            </div>

            {{-- TANGGAL LAHIR --}}
            <div class="mt-4">
                <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                <x-text-input
                    id="tanggal_lahir"
                    class="block mt-1 w-full"
                    type="date"
                    name="tanggal_lahir"
                    required
                />
                <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
            </div>

            {{-- EMAIL --}}
            <div class="mt-4">
                <x-input-label for="email" value="Email" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- PASSWORD --}}
            <div class="mt-4">
                <x-input-label for="password" value="Password" />
                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- CONFIRM --}}
            <div class="mt-4">
                <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                <x-text-input
                    id="password_confirmation"
                    class="block mt-1 w-full"
                    type="password"
                    name="password_confirmation"
                    required
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- ACTION --}}
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}"
                   class="text-sm text-gray-600 hover:underline">
                    Sudah punya akun?
                </a>

                <button
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition">
                    Daftar
                </button>
            </div>

        </form>
    </div>

</x-guest-layout>
