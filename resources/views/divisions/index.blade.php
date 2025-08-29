@extends($layout)

@section('title', 'Bidang')
@section('page-title', 'Bidang')
@section('page-description', 'Daftar bidang dan statistik kegiatan masing-masing bidang')

@section('content')
    <div class="p-6 space-y-6">

        {{-- Header Halaman dengan Tombol Tambah Divisi --}}
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Daftar Bidang</h2>
            @if(auth()->user()->role === 'admin')
                <button @click="isModalOpen = true"
                    class="bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Bidang
                </button>
            @endif
        </div>

        {{-- Daftar Kartu Divisi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($divisions as $division)
                <div @class(['bg-white rounded-lg shadow group relative', 'transition-all duration-500 transform hover:scale-105 hover:shadow-2xl', "hover:bg-[$division->color]/20"])>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white transition-all duration-300 group-hover:shadow-lg"
                                    style="background-color: {{ $division->color }}">
                                    <i class="fas fa-users text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $division->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $division->head }}</p>
                                </div>
                            </div>
                        </div>
                        @if($division->description)
                            <p class="text-gray-600 text-sm mb-4">{{ $division->description }}</p>
                        @endif
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Total Kegiatan:</span>
                                <span class="font-semibold text-gray-900">{{ $division->activities->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Kegiatan Bulan Ini:</span>
                                <span class="font-semibold text-gray-900">
                                    {{ $division->activities->filter(function ($activity) {
                return \Carbon\Carbon::parse($activity->date)->isCurrentMonth(); })->count() }}
                                </span>
                            </div>
                        </div>
                        @if($division->activities->count() > 0)
                            <div class="mt-4 pt-4 border-t">
                                <h4 class="text-sm font-medium text-gray-900 mb-2">Kegiatan Terbaru:</h4>
                                <div class="space-y-2">
                                    @foreach($division->activities->take(3) as $activity)
                                        <div class="text-sm">
                                            <div class="font-medium text-gray-900">{{ $activity->title }}</div>
                                            <div class="text-gray-500">{{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    @if(auth()->user()->isAdmin())
                        <div
                            class="absolute bottom-4 right-4 z-10 flex items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button data-division='@json($division)' @click="openEditModal(JSON.parse($el.dataset.division))"
                                class="px-3 py-1 text-sm bg-yellow-100 text-yellow-800 rounded-full hover:bg-yellow-200 shadow">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form action="{{ route('divisions.destroy', $division) }}" method="POST"
                                onsubmit="return confirm('Anda yakin ingin menghapus divisi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 text-sm bg-red-100 text-red-800 rounded-full hover:bg-red-200 shadow">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
        @push('modals')
            {{-- Modal untuk Tambah Divisi --}}
            <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" style="display: none;">
                <div @click.away="isModalOpen = false" class="bg-white rounded-lg shadow-xl w-full max-w-2xl">
                    <div class="flex justify-between items-center p-4 border-b">
                        <h3 class="text-lg font-semibold">Tambah Bidang Baru</h3>
                        <button @click="isModalOpen = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('divisions.store') }}" method="POST">
                            @csrf
                            <div class="space-y-6">
                                <div><label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama
                                        Bidang</label><input type="text" name="name" id="name"
                                        class="mt-1 block w-full bg-gray-50 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                        required></div>
                                <div><label for="head" class="block text-sm font-semibold text-gray-700 mb-2">Kepala
                                        Bidang</label><input type="text" name="head" id="head"
                                        class="mt-1 block w-full bg-gray-50 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                        required></div>
                                <div><label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi
                                        Singkat</label><textarea name="description" id="description" rows="3"
                                        class="mt-1 block w-full bg-gray-50 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"></textarea>
                                </div>
                                <div><label for="color" class="block text-sm font-semibold text-gray-700 mb-2">Warna
                                        Tema</label><input type="color" name="color" id="color" value="#3b82f6"
                                        class="mt-1 h-10 w-full block border-gray-300 rounded-md cursor-pointer"></div>
                            </div>
                            <div class="mt-8 pt-6 border-t flex justify-end space-x-3">
                                <button type="button" @click="isModalOpen = false"
                                    class="bg-white border border-gray-300 text-gray-800 font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">Batal</button>
                                <button type="submit"
                                    class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 transition">Simpan
                                    Bidang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Modal untuk Edit Divisi --}}
            <div x-show="isEditModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" style="display: none;">
                <div @click.away="isEditModalOpen = false" class="bg-white rounded-lg shadow-xl w-full max-w-2xl">
                    <div class="flex justify-between items-center p-4 border-b">
                        <h3 class="text-lg font-semibold">Edit Bidang</h3>
                        <button @click="isEditModalOpen = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    <div class="p-6">
                        <form :action="editFormUrl" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="space-y-6">
                                <div><label for="edit_name" class="block text-sm font-semibold text-gray-700 mb-2">Nama
                                        Bidang</label><input type="text" name="name" id="edit_name" x-model="editData.name"
                                        class="mt-1 block w-full bg-gray-50 border border-gray-300 rounded-md shadow-sm" required>
                                </div>
                                <div><label for="edit_head" class="block text-sm font-semibold text-gray-700 mb-2">Kepala
                                        Bidang</label><input type="text" name="head" id="edit_head" x-model="editData.head"
                                        class="mt-1 block w-full bg-gray-50 border border-gray-300 rounded-md shadow-sm" required>
                                </div>
                                <div><label for="edit_description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi
                                        Singkat</label><textarea name="description" id="edit_description"
                                        x-model="editData.description" rows="3"
                                        class="mt-1 block w-full bg-gray-50 border border-gray-300 rounded-md shadow-sm"></textarea>
                                </div>
                                <div><label for="edit_color" class="block text-sm font-semibold text-gray-700 mb-2">Warna
                                        Tema</label><input type="color" name="color" id="edit_color" x-model="editData.color"
                                        class="mt-1 h-10 w-full block border-gray-300 rounded-md cursor-pointer"></div>
                            </div>
                            <div class="mt-8 pt-6 border-t flex justify-end space-x-3">
                                <button type="button" @click="isEditModalOpen = false"
                                    class="bg-white border border-gray-300 text-gray-800 font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">Batal</button>
                                <button type="submit"
                                    class="bg-yellow-500 text-white font-semibold px-6 py-2 rounded-lg hover:bg-yellow-600 transition">Simpan
                                    Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endpush
    @endif

@endsection

<!-- untuk hide divisi, dari route web baris 38 -->