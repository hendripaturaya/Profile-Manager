<x-guest-layout>

    {{-- NAVBAR --}}
    <nav class="fixed top-0 w-full bg-gradient-to-r from-slate-900 to-slate-800 shadow z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <span class="text-white font-bold text-lg tracking-wide">
                Profile Manager
            </span>

            <div class="flex items-center gap-4 text-sm">
                <span class="text-gray-300">
                    Login
                </span>

                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition">
                    Register
                </a>
            </div>
        </div>
    </nav>

    <div class="h-28"></div>

    {{-- CARD LOGIN --}}
    <div class="w-full max-w-md mx-auto bg-white shadow-xl rounded-xl p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Login ke Akun
        </h2>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- EMAIL --}}
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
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

            {{-- REMEMBER --}}
            <div class="flex items-center mt-4">
                <input type="checkbox"
                       class="rounded border-gray-300 text-indigo-600"
                       name="remember">
                <span class="ml-2 text-sm text-gray-600">
                    Remember me
                </span>
            </div>

            {{-- ACTION --}}
            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-600 hover:underline"
                       href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif

                <button
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition">
                    Login
                </button>
            </div>

        </form>
    </div>

</x-guest-layout>
