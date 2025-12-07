@extends('layouts.auth', ['title' => 'Daftar - Pohon Harapan'])

@section('content')
    <div>
        <h2 class="text-2xl font-bold leading-9 tracking-tight text-slate-900 font-serif">Buat Akun Baru</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Bergabunglah dengan komunitas peduli lingkungan.
        </p>
    </div>

    <div class="mt-10">
        {{-- Form ini belum berfungsi (action #), hanya UI --}}
        <form action="#" method="POST" class="space-y-6">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-medium leading-6 text-slate-900">Nama Lengkap</label>
                <div class="mt-2">
                    <input id="name" name="name" type="text" autocomplete="name" required
                        class="block w-full rounded-md border-0 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium leading-6 text-slate-900">Alamat Email</label>
                <div class="mt-2">
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="block w-full rounded-md border-0 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium leading-6 text-slate-900">Kata Sandi</label>
                <div class="mt-2">
                    <input id="password" name="password" type="password" required
                        class="block w-full rounded-md border-0 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium leading-6 text-slate-900">Konfirmasi
                    Kata Sandi</label>
                <div class="mt-2">
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="block w-full rounded-md border-0 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <button type="button" onclick="alert('Fitur registrasi akan segera hadir!')"
                    class="flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition-all hover:-translate-y-0.5">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-gray-500">
            Sudah punya akun?
            <a href="{{ route('admin.login') }}"
                class="font-semibold leading-6 text-emerald-600 hover:text-emerald-500 transition-colors">Masuk di sini</a>
        </p>
    </div>
@endsection
