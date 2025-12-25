<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-900 to-slate-800 text-white min-h-screen">

    {{-- NAVBAR --}}
    <nav class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
        <h1 class="font-bold text-xl">
            Profile Manager
        </h1>

        <div class="flex gap-4">
            <a href="{{ route('login') }}"
               class="px-4 py-2 text-sm rounded-lg bg-slate-700 hover:bg-slate-600">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="px-4 py-2 text-sm rounded-lg bg-indigo-600 hover:bg-indigo-700">
                Register
            </a>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="max-w-7xl mx-auto px-6 py-24 text-center">
        <h2 class="text-4xl font-bold mb-6">
            Kelola Profil & Member
            <span class="text-indigo-400">Dengan Mudah</span>
        </h2>

        <p class="text-gray-300 max-w-2xl mx-auto mb-8">
            Profile Manager adalah aplikasi manajemen profil dan member
            berbasis Laravel dengan sistem role & policy.
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('login') }}"
               class="px-6 py-3 bg-indigo-600 rounded-lg font-semibold hover:bg-indigo-700">
                Mulai Sekarang
            </a>

            <a href="{{ route('register') }}"
               class="px-6 py-3 border border-gray-400 rounded-lg hover:bg-white hover:text-black">
                Daftar Akun
            </a>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="text-center text-sm text-gray-400 py-6">
        © {{ date('Y') }} Profile Manager — Laravel
    </footer>

</body>
</html>
