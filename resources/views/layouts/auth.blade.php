<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Pohon Harapan' }}</title>

    {{-- Fonts --}}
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

        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="h-full">
    <div class="flex min-h-full">

        {{-- BAGIAN KIRI: Formulir --}}
        <div
            class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white z-10">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                {{-- Logo --}}
                <div class="mb-10">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div
                            class="w-10 h-10 bg-emerald-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-emerald-200 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-slate-900 tracking-tight font-serif">Pohon<span
                                class="text-emerald-600">Harapan</span></span>
                    </a>
                </div>

                @yield('content')

            </div>
        </div>

        {{-- BAGIAN KANAN: Gambar Visual --}}
        <div class="relative hidden w-0 flex-1 lg:block">
            <img class="absolute inset-0 h-full w-full object-cover"
                src="https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1932&auto=format&fit=crop"
                alt="Forest Background">
            <div class="absolute inset-0 bg-emerald-900/40 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-linear-to-t from-slate-900/80 via-transparent to-transparent"></div>

            <div class="absolute bottom-0 left-0 right-0 p-20 text-white">
                <blockquote class="space-y-2">
                    <p class="text-lg font-serif italic opacity-90">
                        &ldquo;Alam tidak butuh manusia. Manusia butuh alam. Mari kita rawat rumah kita
                        bersama-sama.&rdquo;
                    </p>
                    <footer class="text-sm font-medium text-emerald-200">&mdash; Pohon Harapan Foundation</footer>
                </blockquote>
            </div>
        </div>

    </div>
</body>

</html>
