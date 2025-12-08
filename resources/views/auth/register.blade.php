@extends('layouts.auth', ['title' => 'Daftar - Pohon Harapan'])

@section('content')
    <div>
        <h2 class="text-2xl font-bold leading-9 tracking-tight text-slate-900 font-serif">Buat Akun Baru</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Bergabunglah dengan komunitas peduli lingkungan.
        </p>
    </div>

    <div class="mt-10">

        <form action="/register" method="POST" class="space-y-6">
            @csrf
            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium text-slate-900">Nama Lengkap</label>
                <div class="mt-2">
                    <input name="name" type="text" required
                        class="block w-full rounded-md border-0 py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-slate-900">Email</label>
                <div class="mt-2">
                    <input name="email" type="email" required
                        class="block w-full rounded-md border-0 py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-slate-900">Kata Sandi</label>
                <div class="mt-2">
                    <input name="password" type="password" required
                        class="block w-full rounded-md border-0 py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm font-medium text-slate-900">Konfirmasi Kata Sandi</label>
                <div class="mt-2">
                    <input name="password_confirmation" type="password" required
                        class="block w-full rounded-md border-0 py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <button type="submit"
                class="flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-emerald-500 transition-all">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-10 text-center text-sm text-gray-500">
            Sudah punya akun?
            <a href="{{ route('login') }}"
                class="font-semibold leading-6 text-emerald-600 hover:text-emerald-500 transition-colors">Masuk di sini</a>
        </p>
    </div>
@endsection
