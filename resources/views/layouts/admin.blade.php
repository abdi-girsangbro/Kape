<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - SiKegiatan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
    @stack('styles')
</head>

<body class="bg-gray-100"
    x-data="{ 
        isModalOpen: false, 
        isEditModalOpen: false, 
        editData: {},
        editFormUrl: '',
        openEditModal(division) {
            this.editData = division;
            this.editFormUrl = `/divisions/${division.id}`;
            this.isEditModalOpen = true;
        }
    }" 
    @keydown.escape.window="isModalOpen = false; isEditModalOpen = false"
>
    <div class="flex h-screen overflow-hidden">
        {{-- =============================================== --}}
        {{-- ============ SIDEBAR LENGKAP DIKEMBALIKAN ========= --}}
        {{-- =============================================== --}}
        <aside class="w-64 bg-gradient-to-bl from-slate-900 via-indigo-950 to-black text-white flex-shrink-0 flex flex-col">
            {{-- Logo Area --}}
            <div class="p-4 border-b border-gray-700">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-20 h-auto  flex items-center justify-center flex-shrink-0">
                         <img src="{{ asset('images/logo.png') }}" alt="Logo SiKegiatan" class="h-full w-full object-contain">
                    </div>
                    <span class="text-xl font-semibold">SiKegiatan</span>
                </a>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex-1 px-4 py-4 space-y-2">
                @php
                    $navLinks = [
                        ['name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'fa-home', 'active' => ['dashboard']],
                        ['name' => 'Daftar Kegiatan', 'route' => 'activities.index', 'icon' => 'fa-list', 'active' => ['activities.index', 'activities.create', 'activities.edit', 'activities.show']],
                        ['name' => 'Kalender', 'route' => 'activities.calendar', 'icon' => 'fa-calendar', 'active' => ['activities.calendar']],
                        ['name' => 'Bidang', 'route' => 'divisions.index', 'icon' => 'fa-users', 'active' => ['divisions.index']],
                        ['name' => 'Galeri', 'route' => 'gallery.index', 'icon' => 'fa-images', 'active' => ['gallery.index']],
                    ];
                    
                    $adminLinks = [
                        ['name' => 'Persetujuan', 'route' => 'approval.index', 'icon' => 'fa-check-square', 'count' => $pending_activities_count ?? 0, 'active' => ['approval.index']],
                        ['name' => 'Manajemen Pengguna', 'route' => 'users.index', 'icon' => 'fa-users-cog', 'active' => ['users.index', 'users.create', 'users.edit']],
                    ];
                @endphp

                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}" 
                       @class([
                           'flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors duration-200',
                           'bg-blue-600/20 text-white border-l-4 border-blue-400' => request()->routeIs($link['active']),
                           'text-gray-400 hover:bg-gray-700 hover:text-white' => !request()->routeIs($link['active']),
                       ])>
                        <i class="fas {{ $link['icon'] }} w-5 h-5"></i>
                        <span>{{ $link['name'] }}</span>
                    </a>
                @endforeach

                @if(auth()->user()->isAdmin())
                    <div class="pt-4 mt-4 border-t border-gray-700 space-y-2">
                        @foreach ($adminLinks as $link)
                            <a href="{{ route($link['route']) }}" 
                               @class([
                                   'flex items-center justify-between px-3 py-2 rounded-lg transition-colors duration-200',
                                   'bg-blue-600/20 text-white border-l-4 border-blue-400' => request()->routeIs($link['active']),
                                   'text-gray-400 hover:bg-gray-700 hover:text-white' => !request()->routeIs($link['active']),
                               ])>
                                <div class="flex items-center space-x-3">
                                    <i class="fas {{ $link['icon'] }} w-5 h-5"></i>
                                    <span>{{ $link['name'] }}</span>
                                </div>
                                @if(!empty($link['count']) && $link['count'] > 0)
                                    <span class="bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">{{ $link['count'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </nav>

            {{-- User Profile Area --}}
            <div class="p-4 border-t border-gray-700">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 text-gray-400 hover:text-white w-full">
                        <div class="w-8 h-8 bg-gray-600 rounded-full flex items-center justify-center"><i class="fas fa-user"></i></div>
                        <div class="flex-1 text-left"><div class="text-sm font-medium">{{ auth()->user()->name }}</div></div>
                        <i class="fas fa-chevron-up text-xs" x-show="open"></i>
                        <i class="fas fa-chevron-down text-xs" x-show="!open"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" 
                         x-transition 
                         class="absolute bottom-full mb-2 w-full bg-gray-700 rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('profile.edit') }}" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-600 hover:text-white"><i class="fas fa-user-edit w-5 mr-2"></i>Profil Saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-600 hover:text-white"><i class="fas fa-sign-out-alt w-5 mr-2"></i>Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    {{-- Dropdown kanan atas sudah dihapus --}}
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-sm text-gray-600">@yield('page-description', 'Sistem Informasi Kegiatan')</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-auto p-6 min-h-0">
                @include('layouts.partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('modals')
</body>
</html>