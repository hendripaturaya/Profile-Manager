<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Profile Manager') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-inter antialiased bg-slate-100 flex flex-col min-h-screen">

{{-- ================= NAVBAR ================= --}}
<header class="bg-gradient-to-r from-slate-900 to-slate-800 shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        {{-- LOGO --}}
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-white">
            <x-application-logo class="h-9 w-auto text-indigo-400" />
            <span class="text-lg font-bold tracking-wide">
                Profile Manager
            </span>
        </a>

        {{-- MENU --}}
        <nav class="flex items-center gap-6 text-sm">

            <a href="{{ route('dashboard') }}"
               class="text-slate-300 hover:text-white transition">
                Dashboard
            </a>

            <a href="{{ route('members.index') }}"
               class="text-slate-300 hover:text-white transition">
                Members
            </a>

            {{-- USER --}}
            <div class="flex items-center gap-3 pl-6 border-l border-slate-600">

                <img src="{{ auth()->user()->gambar_profil
                    ? asset('storage/uploads/'.auth()->user()->gambar_profil)
                    : asset('img/default_profile.jpg') }}"
                    class="w-9 h-9 rounded-full border border-white/30">

                <span class="text-white font-medium">
                    {{ auth()->user()->nama }}

                    @if(auth()->user()->role === 'admin')
                        <span class="ml-2 px-2 py-0.5 text-xs bg-red-600 rounded">
                            ADMIN
                        </span>
                    @endif
                </span>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="text-red-400 hover:text-red-300 transition text-sm">
                        Logout
                    </button>
                </form>

            </div>
        </nav>

    </div>
</header>

{{-- ================= MAIN CONTENT ================= --}}
<main class="flex-grow">
    {{ $slot }}
</main>

{{-- ================= FOOTER ================= --}}
<footer class="bg-slate-900 text-slate-300 mt-16">
    <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">

        {{-- ABOUT --}}
        <div>
            <h5 class="text-white font-bold mb-3">
                Profile Manager
            </h5>
            <p class="text-sm leading-relaxed">
                Aplikasi manajemen profil berbasis Laravel
                dengan sistem role dan autentikasi.
            </p>
        </div>

        {{-- COMMUNITY --}}
        <div>
            <h6 class="text-white font-semibold mb-3">Community</h6>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:text-white">Members</a></li>
                <li><a href="#" class="hover:text-white">Activity</a></li>
                <li><a href="#" class="hover:text-white">Forums</a></li>
            </ul>
        </div>

        {{-- SERVICES --}}
        <div>
            <h6 class="text-white font-semibold mb-3">Services</h6>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:text-white">Help</a></li>
                <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                <li><a href="#" class="hover:text-white">Terms & Conditions</a></li>
            </ul>
        </div>

        {{-- CONTACT --}}
        <div>
            <h6 class="text-white font-semibold mb-3">Contact</h6>
            <p class="text-sm mb-2">📧 admin@gmail.com</p>
            <p class="text-sm mb-3">📞 0812-1234-5678</p>

            <div class="flex gap-3 text-lg">
                <span class="hover:text-white cursor-pointer">🌐</span>
                <span class="hover:text-white cursor-pointer">📘</span>
                <span class="hover:text-white cursor-pointer">📸</span>
            </div>
        </div>

    </div>

    <div class="border-t border-slate-700 py-4 text-center text-sm">
        © {{ date('Y') }} Profile Manager. All rights reserved.
    </div>
</footer>
    {{-- ================= TOAST NOTIFICATION ================= --}}
    @if (session('success') || session('error'))

    <div id="toast"
        class="fixed top-6 right-6 z-50 max-w-sm
                px-5 py-4 rounded-xl shadow-xl flex gap-3 items-start
                text-white
                {{ session('success') ? 'bg-green-600' : 'bg-red-600' }}
                animate-toast">

        {{-- ICON --}}
        <div class="text-xl leading-none">
            {{ session('success') ? '✅' : '⚠️' }}
        </div>

        {{-- MESSAGE --}}
        <div class="text-sm font-medium">
            {{ session('success') ?? session('error') }}
        </div>

    </div>

    <style>
    @keyframes toastIn {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .animate-toast {
        animation: toastIn .4s ease-out;
    }
    </style>

    <script>
    setTimeout(() => {
        const toast = document.getElementById('toast');
        if (toast) {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity .4s ease';
            setTimeout(() => toast.remove(), 400);
        }
    }, 3500);
    </script>

    @endif
    {{-- ================= END TOAST ================= --}}

    {{-- ================= SWEETALERT2 ================= --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif
    {{-- ================= END SWEETALERT2 ================= --}}
</body>
</html>
