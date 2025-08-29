@extends($layout)

@section('title', $activity->title . ' - SiKegiatan')
@section('page-title', 'Detail Kegiatan')
@section('page-description', 'Informasi lengkap mengenai kegiatan yang dipilih')

@section('content')
<div class="p-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            {{-- BAGIAN HEADER KARTU (TIDAK BERUBAH) --}}
            <div class="px-6 py-4 border-b">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $activity->title }}</h2>
                        <div class="flex items-center space-x-3 mt-2">
                            @php
                                $displayStatus = $activity->display_status;
                                $statusColors = [
                                    'Terjadwal' => 'bg-blue-100 text-blue-800',
                                    'Berlangsung' => 'bg-yellow-100 text-yellow-800',
                                    'Selesai' => 'bg-green-100 text-green-800',
                                    'Dibatalkan' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$displayStatus] ?? '' }}">{{ $displayStatus }}</span>

                            @if($activity->approval_status === 'approved')
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full"><i class="fas fa-check-circle mr-1"></i>Disetujui</span>
                            @elseif($activity->approval_status === 'pending')
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full"><i class="fas fa-clock mr-1"></i>Menunggu Persetujuan</span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full"><i class="fas fa-times-circle mr-1"></i>Ditolak</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Kembali</a>
                        @can('update', $activity)
                            <a href="{{ route('activities.edit', $activity) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Edit</a>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- BAGIAN KONTEN KARTU --}}
            <div class="p-6 space-y-6">
                {{-- Deskripsi & Detail Kegiatan (TIDAK BERUBAH) --}}
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Deskripsi</h3>
                    <p class="text-gray-600">{{ $activity->description }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t">
                    <div><h4 class="font-medium text-gray-500 mb-1">Divisi</h4><p class="text-gray-800">{{ $activity->division->name }}</p></div>
                    <div><h4 class="font-medium text-gray-500 mb-1">Jenis Kegiatan</h4><p class="text-gray-800">{{ $activity->type }}</p></div>
                    <div><h4 class="font-medium text-gray-500 mb-1">Tanggal & Waktu</h4><p class="text-gray-800">{{ \Carbon\Carbon::parse($activity->date)->isoFormat('dddd, D MMMM Y') }} &bull; {{ \Carbon\Carbon::parse($activity->time)->format('H:i') }} WIB</p></div>
                    <div><h4 class="font-medium text-gray-500 mb-1">Lokasi</h4><p class="text-gray-800">{{ $activity->location }}</p></div>
                    <div><h4 class="font-medium text-gray-500 mb-1">Dibuat Oleh</h4><p class="text-gray-800">{{ $activity->creator?->name ?? 'Anonim' }}</p></div>
                    @if($activity->isApproved())
                        <div><h4 class="font-medium text-gray-500 mb-1">Disetujui Oleh</h4><p class="text-gray-800">{{ $activity->approver?->name ?? 'Anonim' }} pada {{ $activity->approved_at?->isoFormat('D MMMM Y') }}</p></div>
                    @endif
                </div>

                {{-- BAGIAN DOKUMENTASI FOTO (DIMODIFIKASI) --}}
                <div class="pt-4 border-t">
                    <h3 class="font-semibold text-gray-800 mb-4">Dokumentasi Foto</h3>
                    
                    {{-- Galeri Foto --}}
                    @if($activity->photos->isNotEmpty())
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($activity->photos as $photo)
                                <div class="relative group">
                                    <img src="{{ Storage::url($photo->path) }}" alt="Foto Kegiatan" class="rounded-lg object-cover w-full h-32 shadow">
                                    @can('delete', $photo)
                                        <form id="delete-form-{{ $photo->id }}" action="{{ route('photos.destroy', $photo) }}" method="POST" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete({{ $photo->id }})" class="bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center" title="Hapus foto">
                                                <i class="fas fa-trash fa-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Belum ada foto dokumentasi untuk kegiatan ini.</p>
                    @endif

                    {{-- Formulir Unggah --}}
                    @can('addPhoto', $activity)
                        <div class="mt-8 bg-gray-50 p-6 rounded-lg border">
                            <h4 class="font-semibold text-gray-800 mb-2">Unggah Foto Baru</h4>
                            <p class="text-sm text-gray-600 mb-4">Pilih satu atau beberapa foto (maks. 10).</p>
                            <form action="{{ route('activities.photos.store', $activity) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="photos[]" id="photos" 
                                       class="block w-full text-sm text-gray-500
                                              file:mr-4 file:py-2 file:px-4
                                              file:rounded-full file:border-0
                                              file:text-sm file:font-semibold
                                              file:bg-blue-50 file:text-blue-700
                                              hover:file:bg-blue-100"
                                       multiple required accept="image/*">
                                @error('photos.*')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</s pan>
                                @enderror
                                <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    <i class="fas fa-upload mr-2"></i>Unggah
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- SweetAlert2 script untuk konfirmasi hapus (TIDAK BERUBAH) --}}
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Anda Yakin?',
        text: "Foto yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    })
}
</script>
@endpush