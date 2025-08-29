<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiKegiatan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100">
    <div id="app">
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard') }}" class="flex items-center">
                            <img class="h-24 w-auto" src="{{ asset('images/logo.png') }}" alt="Logo SiKegiatan">
                            <div class="ml-3">
                                <!-- <p class="font-bold text-lg text-gray-800">SiKegiatan</p> -->
                                <!-- <p class="text-xs text-gray-500">Sistem Informasi Kegiatan</p> -->
                            </div>
                        </a>
                    </div>
                    <div class="hidden md:block">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('dashboard') }}"
                                class="{{ request()->routeIs('dashboard') ? 'bg-gray-900/75 text-white' : 'text-gray-500 hover:bg-gray-200' }} px-3 py-2 rounded-full text-sm font-medium transition-colors">Home</a>
                            <a href="{{ route('activities.index') }}"
                                class="{{ request()->routeIs(['activities.index', 'activities.create', 'activities.edit', 'activities.show']) ? 'bg-gray-900/75 text-white' : 'text-gray-500 hover:bg-gray-200' }} px-3 py-2 rounded-full text-sm font-medium transition-colors">Kegiatan</a>
                            <a href="{{ route('activities.calendar') }}"
                                class="{{ request()->routeIs('activities.calendar') ? 'bg-gray-900/75 text-white' : 'text-gray-500 hover:bg-gray-200' }} px-3 py-2 rounded-full text-sm font-medium transition-colors">Kalender</a>
                            <a href="{{ route('divisions.index') }}"
                                class="{{ request()->routeIs('divisions.*') ? 'bg-gray-900/75 text-white' : 'text-gray-500 hover:bg-gray-200' }} px-3 py-2 rounded-full text-sm font-medium transition-colors">Bidang</a>
                            <a href="{{ route('gallery.index') }}"
                                class="{{ request()->routeIs('gallery.*') ? 'bg-gray-900/75 text-white' : 'text-gray-500 hover:bg-gray-200' }} px-3 py-2 rounded-full text-sm font-medium transition-colors">Galeri</a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <form action="{{ route('activities.index') }}" method="GET" class="relative">
                            <input type="text" name="search" placeholder="Cari kegiatan..."
                                class="bg-gray-100 rounded-full px-4 py-2 text-sm w-48 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"><i
                                    class="fas fa-search"></i></button>
                        </form>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center focus:outline-none space-x-2">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center"><i
                                        class="fas fa-user"></i></div>
                                <div class="text-left hidden lg:block">
                                    <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">Pengguna</p>
                                </div>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user-edit w-5 mr-2"></i>Profil Saya
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt w-5 mr-2"></i>Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <main class="px-4 sm:px-6 lg:px-8 py-1 w-full">
            @include('layouts.partials.alerts')
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>