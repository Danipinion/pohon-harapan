<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pohon Harapan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased flex flex-col min-h-screen bg-gray-50">

    {{-- Navbar --}}
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div
                    class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center text-white shadow-green-200 shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                        </path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-800 tracking-tight">Pohon<span
                        class="text-green-600">Harapan</span></span>
            </a>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}"
                    class="text-sm font-medium text-gray-600 hover:text-green-600 transition-colors">Beranda</a>
                <a href="{{ route('projects.index') }}"
                    class="text-sm font-medium text-gray-600 hover:text-green-600 transition-colors">Proyek</a>
                <a href="{{ route('about') }}"
                    class="text-sm font-medium text-gray-600 hover:text-green-600 transition-colors">Tentang Kami</a>
            </div>

            <a href="{{ route('projects.index') }}"
                class="hidden md:inline-flex bg-gray-900 text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                Mulai Donasi
            </a>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="grow">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 container mx-auto mt-6"
                role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 container mx-auto mt-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 pt-16 pb-8 mt-20">
        <div class="container mx-auto px-6 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} Pohon Harapan. Built for a Greener Future.</p>
        </div>
    </footer>

</body>

</html>
