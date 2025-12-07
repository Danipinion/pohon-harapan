@extends('layouts.auth', ['title' => 'Login - Pohon Harapan'])

@section('content')
    <div>
        <h2 class="text-2xl font-bold leading-9 tracking-tight text-slate-900 font-serif">Selamat Datang Kembali</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Masuk ke akun Anda untuk melanjutkan.
        </p>
    </div>

    <div class="mt-10">
        @if (session('error'))
            <div class="mb-6 rounded-md bg-red-50 p-4 border border-red-200">
                <div class="flex">
                    <div class="shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Login Gagal</h3>
                        <div class="mt-1 text-sm text-red-700">{{ session('error') }}</div>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Email Input --}}
            <div>
                <label for="email" class="block text-sm font-medium leading-6 text-slate-900">Alamat Email</label>
                <div class="mt-2 relative">
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="block w-full rounded-md border-0 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-inset focus:ring-emerald-600 focus:ring-2 focus:outline-0 sm:text-sm sm:leading-6 transition-all p-2">
                </div>
            </div>

            {{-- Password Input --}}
            <div>
                <label for="password" class="block text-sm font-medium leading-6 text-slate-900">Kata Sandi</label>
                <div class="mt-2">
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="block w-full rounded-md border-0 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 focus:outline-0  sm:text-sm sm:leading-6 transition-all p-2">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox"
                        class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    <label for="remember-me" class="ml-2 block text-sm leading-6 text-slate-900">Ingat saya</label>
                </div>

                <div class="text-sm leading-6">
                    <a href="#" class="font-semibold text-emerald-600 hover:text-emerald-500">Lupa password?</a>
                </div>
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-emerald-500 focus-visible:outline  focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition-all hover:-translate-y-0.5 shadow-emerald-200">
                    Masuk Sekarang
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}"
                class="font-semibold leading-6 text-emerald-600 hover:text-emerald-500 transition-colors">Daftar sebagai
                Donatur</a>
        </p>
    </div>
@endsection
