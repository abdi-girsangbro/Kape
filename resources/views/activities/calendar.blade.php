@extends($layout)

@section('title', 'Kalender Kegiatan')
@section('page-title', 'Kalender Kegiatan')
@section('page-description', 'Lihat jadwal kegiatan dalam tampilan kalender')

@section('content')
@php
    $date = \Carbon\Carbon::create($year, $month, 1);
    $prevMonth = $date->copy()->subMonth();
    $nextMonth = $date->copy()->addMonth();
    $daysInMonth = $date->daysInMonth;
    $startOfWeek = $date->dayOfWeek;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Kolom Utama: Kalender --}}
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">{{ $date->isoFormat('MMMM Y') }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('activities.calendar', ['year' => $prevMonth->year, 'month' => $prevMonth->month]) }}" class="px-3 py-1 bg-gray-200 rounded-md hover:bg-gray-300">&lt;</a>
                <a href="{{ route('activities.calendar') }}" class="px-3 py-1 bg-blue-100 text-blue-800 rounded-md hover:bg-blue-200">Hari Ini</a>
                <a href="{{ route('activities.calendar', ['year' => $nextMonth->year, 'month' => $nextMonth->month]) }}" class="px-3 py-1 bg-gray-200 rounded-md hover:bg-gray-300">&gt;</a>
            </div>
        </div>

        <div class="grid grid-cols-7 gap-1 text-center font-medium text-gray-600">
            @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $dayName)
                <div class="py-2">{{ $dayName }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-7 gap-1">
            @for ($i = 0; $i < $startOfWeek; $i++)
                <div></div>
            @endfor

            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $currentDate = \Carbon\Carbon::create($year, $month, $day);
                    $dateKey = $currentDate->format('Y-m-d');
                    $isToday = $currentDate->isToday();
                @endphp
                <div class="border rounded-lg p-2 h-24 flex flex-col {{ $isToday ? 'bg-blue-50 border-blue-200' : '' }}">
                    <div class="font-semibold {{ $isToday ? 'text-blue-600' : '' }}">{{ $day }}</div>
                    @if(isset($activitiesByDate[$dateKey]))
                        <div class="space-y-1 mt-1 overflow-y-auto text-xs">
                            @foreach($activitiesByDate[$dateKey] as $activity)
                                {{-- MODIFIKASI: Warna badge disesuaikan dengan warna divisi --}}
                                <a href="{{ route('activities.show', $activity) }}" 
                                   class="block p-1 rounded-md text-white truncate"
                                   style="background-color: {{ $activity->division->color ?? '#3B82F6' }}" 
                                   title="{{ $activity->title }}">
                                    {{ $activity->title }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>

    {{-- Kolom Kanan: Sidebar Informasi --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold mb-4">Kegiatan Bulan Ini ({{ $monthlyActivities->count() }})</h3>
            <div class="space-y-3 max-h-60 overflow-y-auto">
                @forelse($monthlyActivities as $activity)
                    <div>
                        <a href="{{ route('activities.show', $activity) }}" class="font-medium text-gray-800 hover:text-blue-600">{{ $activity->title }}</a>
                        <p class="text-sm text-gray-500">{{ $activity->date->format('d M Y') }} - {{ $activity->division->name }}</p>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-4">
                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                        <p>Tidak ada kegiatan bulan ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold mb-4">Keterangan Warna Divisi</h3>
            <div class="space-y-2 text-sm">
                {{-- MODIFIKASI: Keterangan warna dibuat dinamis --}}
                @foreach($divisions as $division)
                    <div class="flex items-center">
                        <span class="w-4 h-4 rounded-full mr-2" style="background-color: {{ $division->color }};"></span>
                        {{ $division->name }}
                    </div>
                @endforeach
                <div class="flex items-center pt-2 border-t mt-2">
                    <span class="w-4 h-4 rounded-full bg-blue-50 border border-blue-200 mr-2"></span>
                    Hari Ini
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
