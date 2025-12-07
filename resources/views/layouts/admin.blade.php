<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Pohon Harapan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="p-6 text-center border-b border-gray-800">
                <h2 class="text-2xl font-bold text-green-500">Admin Panel</h2>
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-green-400' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.projects.index') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 {{ request()->routeIs('admin.projects.*') ? 'bg-gray-800 text-green-400' : '' }}">
                    Kelola Proyek
                </a>
            </nav>
            <div class="p-4 border-t border-gray-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left block py-2.5 px-4 rounded hover:bg-red-600 hover:text-white transition duration-200 text-gray-400">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800">
                    @yield('title', 'Dashboard')
                </h1>
                <div class="text-sm text-gray-600">
                    Login sebagai Admin
                </div>
            </header>

            <main class="flex-1 p-6 overflow-y-auto">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <strong class="font-bold">Sukses!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
