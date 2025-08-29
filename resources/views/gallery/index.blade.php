@extends($layout)

@section('title', 'Galeri')
@section('page-title', 'Galeri Dokumentasi')
@section('page-description', 'Koleksi foto dari kegiatan-kegiatan yang telah dilaksanakan')

@section('content')
<div class="space-y-6">
    {{-- 1. Filter yang Didesain Ulang --}}
    <div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 md:mb-0">Filter Galeri</h3>
        <div class="flex items-center space-x-4 w-full md:w-auto">
            <form method="GET" class="flex-grow md:flex-grow-0 flex items-center space-x-2">
                <select name="division_id" class="w-full md:w-48 border-gray-300 rounded-md shadow-sm">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $division)
                    <option value="{{ $division->id }}" {{ request('division_id') == $division->id ? 'selected' : '' }}>
                        {{ $division->name }}
                    </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>
            <div class="bg-gray-200 text-gray-800 text-sm font-bold px-3 py-2 rounded-md">
                Total: {{ $photos->total() }} foto
            </div>
        </div>
    </div>

    {{-- 2. Layout Grid Dua Kolom --}}
    @if($photosByActivity->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($photosByActivity as $activityData)
        <div class="bg-white rounded-lg shadow flex flex-col">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">{{ $activityData['activity']->title }}</h3>
                <p class="text-sm text-gray-500">{{ $activityData['activity']->division->name }} | {{ \Carbon\Carbon::parse($activityData['activity']->date)->format('d M Y') }}</p>
            </div>
            <div class="p-6 flex-grow">
                {{-- 3. Grid Foto yang Disesuaikan --}}
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach($activityData['photos'] as $photo)
                    <div class="relative group cursor-pointer overflow-hidden rounded-lg aspect-square" onclick="openPhotoModal('{{ $photo->full_url }}', '{{ addslashes($activityData['activity']->title) }}')">
                        <img src="{{ $photo->full_url }}" alt="{{ $activityData['activity']->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center">
                            <i class="fas fa-eye text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <i class="fas fa-images text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada dokumentasi ditemukan</h3>
        <p class="text-gray-600">Coba ubah filter atau tambahkan dokumentasi ke kegiatan yang telah disetujui.</p>
    </div>
    @endif

    @if($photos->hasPages())
    <div class="pt-4">
        {{ $photos->links() }}
    </div>
    @endif
</div>

{{-- Lightbox Modal (Tidak Berubah) --}}
<div id="photoModal" class="hidden fixed inset-0 bg-black bg-opacity-80 z-50 flex items-center justify-center p-4" onclick="closePhotoModal()">
    <div class="relative max-w-4xl max-h-[90vh]" onclick="event.stopPropagation()">
        <button onclick="closePhotoModal()" class="absolute -top-4 -right-4 text-white text-3xl z-10 hover:text-gray-300">&times;</button>
        <img id="modalPhoto" src="" alt="Tampilan Foto" class="max-w-full max-h-[90vh] object-contain rounded-lg">
        <div id="modalTitle" class="text-center text-white p-2 bg-black bg-opacity-50 rounded-b-lg absolute bottom-0 left-0 right-0"></div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Script Lightbox (Tidak Berubah) --}}
<script>
function openPhotoModal(photoUrl, title) {
    document.getElementById('photoModal').classList.remove('hidden');
    document.getElementById('modalPhoto').src = photoUrl;
    document.getElementById('modalTitle').textContent = title;
    document.body.style.overflow = 'hidden';
}
function closePhotoModal() {
    document.getElementById('photoModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('photoModal').classList.contains('hidden')) {
        closePhotoModal();
    }
});
</script>
@endpush