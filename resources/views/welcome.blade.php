<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Profile Manager') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white min-h-screen flex flex-col">

    {{-- ================= NAVBAR ================= --}}
    <nav class="w-full">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <h1 class="text-xl font-bold tracking-wide">
                Profile Manager
            </h1>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('login') }}"
                   class="text-gray-300 hover:text-white transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 transition font-semibold">
                    Register
                </a>
            </div>

        </div>
    </nav>

    {{-- ================= HERO ================= --}}
    <main class="flex-1 flex items-center justify-center text-center px-6">
        <div class="max-w-3xl space-y-8">

            <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
                Kelola Profil & Member
                <span class="text-indigo-400">Dengan Mudah</span>
            </h2>

            <p class="text-gray-300 text-lg leading-relaxed">
                <strong>Profile Manager</strong> adalah aplikasi manajemen profil dan member
                berbasis Laravel dengan sistem autentikasi, role, dan policy.
                Dirancang untuk kebutuhan akademik dan pengelolaan user modern.
            </p>

            {{-- CTA --}}
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="{{ route('login') }}"
                   class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-lg font-semibold transition">
                    Mulai Sekarang
                </a>

                <a href="{{ route('register') }}"
                   class="px-6 py-3 border border-gray-400 hover:border-white rounded-lg font-semibold transition">
                    Daftar Akun
                </a>
            </div>

        </div>
    </main>

    {{-- ================= FEATURE ================= --}}
    <section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

        <div class="bg-slate-800/60 rounded-xl p-6 shadow">
            <h3 class="text-lg font-bold mb-2">Manajemen Profil</h3>
            <p class="text-sm text-gray-300">
                Setiap user dapat mengelola data profil pribadi secara mandiri.
            </p>
        </div>

        <div class="bg-slate-800/60 rounded-xl p-6 shadow">
            <h3 class="text-lg font-bold mb-2">Role & Policy</h3>
            <p class="text-sm text-gray-300">
                Admin memiliki kontrol penuh, user hanya akses sesuai haknya.
            </p>
        </div>

        <div class="bg-slate-800/60 rounded-xl p-6 shadow">
            <h3 class="text-lg font-bold mb-2">Keamanan Akses</h3>
            <p class="text-sm text-gray-300">
                Sistem autentikasi Laravel Breeze yang aman dan teruji.
            </p>
        </div>

    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="border-t border-slate-700 py-6 text-center text-sm text-gray-400">
        © {{ date('Y') }} Profile Manager — Laravel
    </footer>

</body>
</html>
