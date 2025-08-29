@extends('layouts.admin')

@section('title', 'Persetujuan Kegiatan')
@section('page-title', 'Persetujuan Kegiatan')
@section('page-description', 'Setujui atau tolak pengajuan kegiatan baru dari pengguna.')

@section('content')
<div class="space-y-8">
    
    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-yellow-100 border-l-4 border-yellow-400 p-6 rounded-lg shadow-sm flex items-center justify-between">
            <div><p class="text-sm font-medium text-yellow-800">Menunggu Persetujuan</p><p class="text-3xl font-bold text-yellow-900">{{ $stats['pending'] }}</p></div>
            <i class="fas fa-clock text-4xl text-yellow-400 opacity-50"></i>
        </div>
        <div class="bg-green-100 border-l-4 border-green-400 p-6 rounded-lg shadow-sm flex items-center justify-between">
            <div><p class="text-sm font-medium text-green-800">Disetujui</p><p class="text-3xl font-bold text-green-900">{{ $stats['approved'] }}</p></div>
            <i class="fas fa-check-circle text-4xl text-green-400 opacity-50"></i>
        </div>
        <div class="bg-red-100 border-l-4 border-red-400 p-6 rounded-lg shadow-sm flex items-center justify-between">
            <div><p class="text-sm font-medium text-red-800">Ditolak</p><p class="text-3xl font-bold text-red-900">{{ $stats['rejected'] }}</p></div>
            <i class="fas fa-times-circle text-4xl text-red-400 opacity-50"></i>
        </div>
    </div>

    {{-- Layout Kanban 3 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        {{-- KOLOM MENUNGGU PERSETUJUAN --}}
        <div class="bg-yellow-50 rounded-lg p-4 space-y-4">
            <h3 class="font-semibold text-gray-800 flex items-center"><span class="w-3 h-3 rounded-full bg-yellow-400 mr-3"></span>Menunggu Persetujuan ({{ $pending_activities->count() }})</h3>
            @forelse($pending_activities as $activity)
            <div class="bg-white rounded-lg shadow-md p-4">
                <h4 class="font-bold text-gray-900">{{ $activity->title }}</h4>
                <p class="text-xs text-gray-500 mt-1">Diajukan oleh: {{ $activity->creator->name }}</p>
                <div class="mt-3 text-xs text-gray-600 space-y-1">
                    <p><i class="fas fa-sitemap w-4 mr-1"></i> {{ $activity->division->name }}</p>
                    <p><i class="fas fa-calendar-alt w-4 mr-1"></i> {{ $activity->date->format('d M Y') }}</p>
                </div>
                <div class="flex items-center justify-end space-x-2 mt-4">
                    <form id="reject-form-{{ $activity->id }}" action="{{ route('approval.reject', $activity) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="reason" id="reason-{{ $activity->id }}">
                        <button type="button" onclick="confirmReject({{ $activity->id }})" class="px-3 py-1 text-sm bg-red-100 text-red-800 rounded-md hover:bg-red-200 transition"><i class="fas fa-times"></i> Tolak</button>
                    </form>
                    <form action="{{ route('approval.approve', $activity) }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" class="px-3 py-1 text-sm bg-green-100 text-green-800 rounded-md hover:bg-green-200 transition"><i class="fas fa-check"></i> Setujui</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500 text-center p-4">Tidak ada pengajuan kegiatan baru.</p>
            @endforelse
        </div>

        {{-- KOLOM DISETUJUI --}}
        <div class="bg-green-50 rounded-lg p-4 space-y-4">
            <h3 class="font-semibold text-gray-800 flex items-center"><span class="w-3 h-3 rounded-full bg-green-400 mr-3"></span>Disetujui (10 Terbaru)</h3>
            {{-- MODIFIKASI: Kode kartu dikembalikan --}}
            @forelse($approved_activities as $activity)
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h4 class="font-bold text-gray-800">{{ $activity->title }}</h4>
                <p class="text-xs text-gray-500 mt-1">Oleh: {{ $activity->division->name }}</p>
                <p class="text-xs text-green-600 mt-2">Disetujui {{ $activity->approved_at->diffForHumans() }}</p>
            </div>
            @empty
            <p class="text-sm text-gray-500 text-center p-4">Belum ada kegiatan yang disetujui.</p>
            @endforelse
        </div>

        {{-- KOLOM DITOLAK --}}
        <div class="bg-red-50 rounded-lg p-4 space-y-4">
            <h3 class="font-semibold text-gray-800 flex items-center"><span class="w-3 h-3 rounded-full bg-red-400 mr-3"></span>Ditolak (10 Terbaru)</h3>
            {{-- MODIFIKASI: Kode kartu dikembalikan --}}
            @forelse($rejected_activities as $activity)
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h4 class="font-bold text-gray-800">{{ $activity->title }}</h4>
                <p class="text-xs text-gray-500 mt-1">Oleh: {{ $activity->division->name }}</p>
                @if($activity->rejection_reason)
                <p class="text-xs text-red-600 mt-2 italic">Alasan: {{ $activity->rejection_reason }}</p>
                @endif
            </div>
            @empty
            <p class="text-sm text-gray-500 text-center p-4">Tidak ada kegiatan yang ditolak.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Script untuk konfirmasi penolakan --}}
<script>
function confirmReject(id) {
    Swal.fire({
        title: 'Tolak Kegiatan Ini?',
        text: 'Harap berikan alasan penolakan:',
        icon: 'warning',
        input: 'text',
        inputPlaceholder: 'Contoh: Jadwal bentrok dengan kegiatan lain',
        inputValidator: (value) => {
            if (!value) {
                return 'Anda harus memberikan alasan penolakan!'
            }
        },
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Tolak!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            document.getElementById('reason-' + id).value = result.value;
            document.getElementById('reject-form-' + id).submit();
        }
    })
}
</script>
@endpush