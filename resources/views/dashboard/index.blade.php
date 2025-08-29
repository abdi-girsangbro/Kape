@extends($layout)

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas dan statistik sistem')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Kegiatan</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_activities'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Disetujui</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['approved_activities'] }}</p>
                    </div>
                </div>
            </div>
            @if(auth()->user()->isAdmin())
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Menunggu Persetujuan</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_activities'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-lg">
                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Ditolak</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['rejected_activities'] }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kegiatan per Bulan ({{ now()->year }})</h3>
                <div class="relative h-80">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Kegiatan</h3>
                <div class="relative h-80">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Kegiatan Terbaru</h3>
                </div>
                <div class="p-6">
                    @forelse($recentActivities as $activity)
                        <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b' : '' }}">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $activity->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $activity->division->name }}</p>
                                <p class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($activity->approval_status === 'approved')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Disetujui</span>
                                @elseif($activity->approval_status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Ditolak</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Belum ada kegiatan terbaru</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Kegiatan Mendatang</h3>
                </div>
                <div class="p-6">
                    @forelse($upcomingActivities as $activity)
                        <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b' : '' }}">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $activity->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $activity->division->name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }} &bull;
                                    {{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}
                                </p>
                            </div>
                            <div>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                    {{ $activity->display_status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Tidak ada kegiatan mendatang</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const monthlyLabels = {!! json_encode($monthlyData->pluck('month')) !!};
            const monthlyDataPoints = {!! json_encode($monthlyData->pluck('count')) !!};
            const statusDataObject = {!! json_encode($statusData) !!};
            const statusLabels = Object.keys(statusDataObject);
            const statusDataPoints = Object.values(statusDataObject);

            const ctxMonthly = document.getElementById('monthlyChart');
            if (ctxMonthly) {
                new Chart(ctxMonthly, {
                    type: 'bar',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Jumlah Kegiatan',
                            data: monthlyDataPoints,
                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                            borderColor: 'rgba(54, 162, 235, 1)'
                        }]
                    },
                    options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
                });
            }

            const ctxStatus = document.getElementById('statusChart');
            if (ctxStatus) {
                new Chart(ctxStatus, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusDataPoints,
                            backgroundColor: ['#36A2EB', '#bdf73fff', '#4BC0C0', '#FF6384'],
                            hoverOffset: 2
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }
        });
    </script>
@endpush