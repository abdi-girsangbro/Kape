@extends($layout)

@section('title', 'Kegiatan')
@section('page-title', 'Daftar Kegiatan')
@section('page-description', auth()->user()->isAdmin() ? 'Kelola semua kegiatan dari berbagai divisi' : 'Daftar kegiatan yang telah disetujui')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <p class="text-gray-600">
                Menampilkan {{ $activities->count() }} dari {{ $activities->total() }} total kegiatan.
            </p>
        </div>
        {{-- Tombol dengan warna gradasi oranye baru --}}
        <a href="{{ route('activities.create') }}"
            class="bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold px-4 py-2 rounded-lg hover:from-amber-600 hover:to-orange-700 transition duration-200 shadow hover:shadow-lg transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            {{ auth()->user()->isAdmin() ? 'Tambah Kegiatan' : 'Ajukan Kegiatan' }}
        </a>
    </div>

    {{-- =================================================================== --}}
    {{-- ============ BLOK FILTER YANG SUDAH LIA MODIFIKASI ============== --}}
    {{-- =================================================================== --}}
    <div class="bg-gradient-to-br from-gray-50 via-white to-blue-50 rounded-xl shadow p-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-filter text-gray-400 mr-3"></i>
            Filter & Cari Kegiatan
        </h3>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Judul/Deskripsi</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Masukkan kata kunci..." class="w-full bg-gray-50 border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                <select name="division_id" class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $division)
                    <option value="{{ $division->id }}" {{ request('division_id') == $division->id ? 'selected' : '' }}>
                        {{ $division->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                    <option value="">Semua Status</option>
                    <option value="Terjadwal" {{ request('status') == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="Berlangsung" {{ request('status') == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 text-white font-semibold px-4 py-2 rounded-md hover:from-sky-600 hover:to-indigo-700 transition duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
            </div>
        </form>
    </div>
    {{-- =================================================================== --}}
    {{-- ======================= AKHIR BLOK FILTER ======================= --}}
    {{-- =================================================================== --}}


    <div class="space-y-4">
       @forelse($activities as $activity)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6 border-l-4" 
     style="border-left-color: {{ $activity->division->color ?? '#cccccc' }}">
            <div class="flex justify-between items-start gap-4">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $activity->title }}</h3>
                    <p class="text-gray-600 mb-3 text-sm">{{ Str::limit($activity->description, 150) }}</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-500">
                        <div class="flex items-center"><i class="fas fa-users w-4 h-4 mr-2"></i><span>{{ $activity->division->name }}</span></div>
                        <div class="flex items-center"><i class="fas fa-calendar w-4 h-4 mr-2"></i><span>{{ $activity->date->format('d M Y') }}</span></div>
                       <span>{{ $activity->start_time ? \Carbon\Carbon::parse($activity->start_time)->format('H:i') : '-' }}</span>
                        <div class="flex items-center"><i class="fas fa-map-marker-alt w-4 h-4 mr-2"></i><span>{{ $activity->location }}</span></div>
                    </div>
                    @if($activity->creator)
                    <div class="mt-3 text-xs text-gray-400">Dibuat oleh: {{ $activity->creator->name }}</div>
                    @endif
                </div>

                <div class="flex flex-col items-end gap-y-4">
                    <span @class([
                        'text-xs font-semibold px-3 py-1 rounded-full whitespace-nowrap',
                        'bg-blue-100 text-blue-800' => $activity->display_status === 'Terjadwal',
                        'bg-yellow-100 text-yellow-800' => $activity->display_status === 'Berlangsung',
                        'bg-green-100 text-green-800' => $activity->display_status === 'Selesai',
                        'bg-gray-100 text-gray-800' => $activity->display_status === 'Dibatalkan',
                    ])>
                        {{ $activity->display_status }}
                    </span>
                    <a href="{{ route('activities.show', $activity) }}" class="p-3 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 self-end" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-calendar-times text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada kegiatan ditemukan</h3>
            <p class="text-gray-600">Coba ubah filter atau tambah kegiatan baru.</p>
        </div>
    @endforelse
    </div>

    @if($activities->hasPages())
        <div class="flex justify-center">{{ $activities->links() }}</div>
    @endif
</div>
@endsection