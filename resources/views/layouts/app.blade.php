<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pohon Harapan - Pulihkan Bumi Kita</title>

    {{-- Google Fonts: Inter & Playfair Display (Kombinasi Modern & Elegan) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="font-sans text-slate-600 antialiased flex flex-col min-h-screen bg-slate-50">

    {{-- Navbar --}}
    <nav class="bg-white sticky top-0 z-50 border-b border-slate-200 shadow-sm">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-emerald-600 rounded-lg flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                        </path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-slate-900 tracking-tight font-serif">Pohon<span
                        class="text-emerald-600">Harapan</span></span>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center space-x-10">
                <a href="{{ route('home') }}"
                    class="text-sm font-medium text-slate-600 hover:text-emerald-600 transition-colors">Beranda</a>
                <a href="{{ route('projects.index') }}"
                    class="text-sm font-medium text-slate-600 hover:text-emerald-600 transition-colors">Jelajahi
                    Proyek</a>
                <a href="{{ route('about') }}"
                    class="text-sm font-medium text-slate-600 hover:text-emerald-600 transition-colors">Tentang Kami</a>
            </div>

            {{-- CTA Button --}}
            <a href="{{ route('projects.index') }}"
                class="hidden md:inline-flex bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-emerald-600 transition-colors duration-300">
                Mulai Donasi
            </a>

            {{-- Mobile Menu Button (Placeholder) --}}
            <button class="md:hidden text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="grow">
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 mx-auto max-w-7xl mt-6 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div
                class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 mx-auto max-w-7xl mt-6 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Professional Footer --}}
    <footer class="bg-slate-900 text-slate-300 pt-20 pb-10 border-t border-slate-800 mt-24">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-emerald-600 rounded flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white font-serif">Pohon<span
                                class="text-emerald-500">Harapan</span></span>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-400">
                        Platform untuk restorasi hutan dan penghijauan kembali Indonesia. Transparan,
                        terpercaya, dan berdampak nyata.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-6">Tentang</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Cerita Kami</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Transparansi</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Karir</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-6">Dukungan</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Syarat & Ketentuan</a>
                        </li>
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Kebijakan Privasi</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-6">Berlangganan</h4>
                    <p class="text-sm text-slate-400 mb-4">Dapatkan kabar terbaru tentang proyek penghijauan.</p>
                    <form action="#" class="flex gap-2">
                        <input type="email" placeholder="Email Anda"
                            class="bg-slate-800 border-none text-white text-sm rounded px-4 py-2 w-full focus:ring-2 focus:ring-emerald-500">
                        <button
                            class="bg-emerald-600 text-white px-4 py-2 rounded text-sm hover:bg-emerald-500 transition-colors">Kirim</button>
                    </form>
                </div>
            </div>
            <div
                class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} Pohon Harapan Foundation. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white">Instagram</a>
                    <a href="#" class="hover:text-white">Twitter</a>
                    <a href="#" class="hover:text-white">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
