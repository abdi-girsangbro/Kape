@extends($layout)

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-description', 'Kelola informasi pribadi dan preferensi akun Anda.')

@section('content')
    <div class="space-y-6">

        {{-- BAGIAN HEADER PROFIL BARU --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
                <div class="relative">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center ring-4 ring-gray-200">
                        <span class="text-5xl font-bold text-white">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    {{-- Tombol ganti foto bisa ditambahkan di sini nanti --}}
                </div>
                <div class="flex-grow text-center md:text-left">
                    <h1 class="text-3xl font-bold text-gray-800">{{ auth()->user()->name }}</h1>
                    <p class="text-gray-500">{{ '@' . auth()->user()->username }}</p>
                    <div class="flex flex-wrap justify-center md:justify-start items-center gap-x-4 gap-y-1 mt-2 text-sm text-gray-600">
                        <span><i class="fas fa-envelope fa-fw mr-1 opacity-50"></i>{{ auth()->user()->email }}</span>
                        <span class="hidden md:inline">•</span>
                        <span><i class="fas fa-calendar-alt fa-fw mr-1 opacity-50"></i>Bergabung Sejak {{ auth()->user()->created_at->format('F Y') }}</span>
                        <span class="hidden md:inline">•</span>
                        <span><i class="fas fa-building fa-fw mr-1 opacity-50"></i>{{ auth()->user()->division->name ?? 'Belum Ditentukan' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                <p class="font-bold">Sukses</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KOLOM KIRI (FORM DENGAN TAB) --}}
            <div class="lg:col-span-2">
                {{-- Kontainer Tab dengan Alpine.js --}}
                <div x-data="{ tab: 'profil' }" class="bg-white rounded-lg shadow">
                    {{-- Navigasi Tab --}}
                    <div class="border-b border-gray-200">
                        <nav class="flex -mb-px space-x-6 px-6">
                            <button @click="tab = 'profil'"
                                :class="{ 'border-orange-500 text-orange-600': tab === 'profil', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'profil' }"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                                Profil
                            </button>
                            <button @click="tab = 'keamanan'"
                                :class="{ 'border-orange-500 text-orange-600': tab === 'keamanan', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'keamanan' }"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                                Keamanan
                            </button>
                        </nav>
                    </div>

                    {{-- Konten Tab --}}
                    <div class="p-6">
                        {{-- Tab 1: Form Informasi Profil --}}
                        <div x-show="tab === 'profil'" style="display: none;">
                             <h3 class="font-semibold text-lg text-gray-800 mb-1">Informasi Akun</h3>
                             <p class="text-sm text-gray-500 mb-6">Perbarui informasi kontak dan data pribadi Anda.</p>
                            <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                                @csrf
                                @method('patch')
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                    <input id="name" name="name" type="text"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500"
                                        value="{{ old('name', $user->name) }}" required autofocus>
                                    @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input id="email" name="email" type="email"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit"
                                        class="bg-orange-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-orange-700 transition shadow">Simpan
                                        Perubahan</button>
                                </div>
                            </form>
                        </div>

                        {{-- Tab 2: Form Ubah Password --}}
                        <div x-show="tab === 'keamanan'" style="display: none;">
                            <h3 class="font-semibold text-lg text-gray-800 mb-1">Ubah Password</h3>
                             <p class="text-sm text-gray-500 mb-6">Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.</p>
                            <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                                @csrf
                                @method('put')
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-700">Password Saat Ini</label>
                                    <input id="current_password" name="current_password" type="password"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500" required>
                                    @error('current_password', 'updatePassword') <span
                                    class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                                    <input id="password" name="password" type="password"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500" required>
                                    @error('password', 'updatePassword') <span class="text-sm text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500" required>
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit"
                                        class="bg-orange-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-orange-700 transition shadow">Simpan
                                        Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (STATISTIK & AKTIVITAS BARU) --}}
            <div class="space-y-6">
                {{-- Kartu Statistik Aktivitas Baru --}}
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-semibold text-lg text-gray-800 mb-4">Statistik Aktivitas</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-center">
                        <div>
                            <i class="fas fa-layer-group text-orange-500 text-2xl"></i>
                            <p class="text-2xl font-bold text-gray-800 mt-1">0</p>
                            <p class="text-xs text-gray-500">Total Kegiatan</p>
                        </div>
                        <div>
                            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            <p class="text-2xl font-bold text-gray-800 mt-1">0</p>
                            <p class="text-xs text-gray-500">Selesai</p>
                        </div>
                        <div>
                            <i class="fas fa-clock text-blue-500 text-2xl"></i>
                            <p class="text-2xl font-bold text-gray-800 mt-1">0</p>
                            <p class="text-xs text-gray-500">Mendatang</p>
                        </div>
                    </div>
                </div>

                {{-- Kartu Aktivitas Terbaru Baru (Timeline) --}}
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-semibold text-lg text-gray-800 mb-4">Aktivitas Terbaru</h3>
                    <div class="space-y-4">
                        {{-- Contoh Item Timeline --}}
                        <div class="flex">
                            <div class="h-10 w-10 bg-green-100 rounded-full flex-shrink-0 flex items-center justify-center mr-3">
                                <i class="fas fa-key text-green-500"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-700">Login terakhir dari perangkat baru</p>
                                <p class="text-xs text-gray-400">Hari ini</p>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="h-10 w-10 bg-blue-100 rounded-full flex-shrink-0 flex items-center justify-center mr-3">
                                <i class="fas fa-user-edit text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-700">Informasi profil berhasil diperbarui</p>
                                <p class="text-xs text-gray-400">2 hari lalu</p>
                            </div>
                        </div>
                         <div class="flex">
                            <div class="h-10 w-10 bg-orange-100 rounded-full flex-shrink-0 flex items-center justify-center mr-3">
                                <i class="fas fa-plus-circle text-orange-500"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-700">Mengajukan kegiatan 'Rapat Bulanan'</p>
                                <p class="text-xs text-gray-400">5 hari lalu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Menambahkan Alpine.js jika belum ada di layout utama --}}
<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
@endpush