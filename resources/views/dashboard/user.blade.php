@extends($layout)

@section('title', 'Home')

@push('styles')
<style>
    /* Menyembunyikan scrollbar standar agar terlihat rapi */
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Header Selamat Datang --}}
    <div class="p-8 rounded-lg bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-lg">
        <h1 class="text-3xl font-bold">Selamat Datang di SiKegiatan! ✨</h1>
        <p class="mt-2 opacity-90">Kelola dan ikuti perkembangan kegiatan Dinas Lingkungan Hidup kota Medan dengan mudah.</p>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-blue-100 p-6 rounded-lg shadow flex items-center justify-between transition duration-500 transform hover:scale-105 hover:shadow-xl">
            <div><p class="text-sm font-medium text-blue-800">Total Kegiatan</p><p class="text-2xl font-bold text-blue-900">{{ $stats['total_kegiatan'] }}</p></div>
            <i class="fas fa-calendar-alt text-3xl text-blue-400"></i>
        </div>
        <div class="bg-yellow-100 p-6 rounded-lg shadow flex items-center justify-between transition duration-500 transform hover:scale-105 hover:shadow-xl">
            <div><p class="text-sm font-medium text-yellow-800">Sedang Berlangsung</p><p class="text-2xl font-bold text-yellow-900">{{ $stats['sedang_berlangsung'] }}</p></div>
            <i class="fas fa-chart-line text-3xl text-yellow-400"></i>
        </div>
        <div class="bg-green-100 p-6 rounded-lg shadow flex items-center justify-between transition duration-500 transform hover:scale-105 hover:shadow-xl">
            <div><p class="text-sm font-medium text-green-800">Selesai</p><p class="text-2xl font-bold text-green-900">{{ $stats['selesai'] }}</p></div>
            <i class="fas fa-star text-3xl text-green-400"></i>
        </div>
        <div class="bg-indigo-100 p-6 rounded-lg shadow flex items-center justify-between transition duration-500 transform hover:scale-105 hover:shadow-xl">
            <div><p class="text-sm font-medium text-indigo-800">Total Foto</p><p class="text-2xl font-bold text-indigo-900">{{ $stats['total_foto'] }}</p></div>
            <i class="fas fa-image text-3xl text-indigo-400"></i>
        </div>
    </div>

    {{-- Slider Kegiatan Berlangsung --}}
    @if($ongoingActivities->isNotEmpty())
    <div x-data="{ activeSlide: 1, totalSlides: {{ $ongoingActivities->count() }} }" class="relative">
        <div class="overflow-hidden rounded-lg shadow-lg border-l-4  h-80">
            @foreach($ongoingActivities as $activity)
                <div x-show="activeSlide === {{ $loop->iteration }}" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="bg-white h-full"
                     style="display: none;">
                    <div class="grid grid-cols-1 md:grid-cols-3 h-full">
                        <div class="md:col-span-1 h-full">
                            @if($activity->photos->isNotEmpty())
                                <img src="{{ Storage::url($activity->photos->first()->path) }}" alt="Foto {{ $activity->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center"><i class="fas fa-image text-6xl text-gray-400"></i></div>
                            @endif
                        </div>
                        <div class="md:col-span-2 p-6 flex flex-col">
                            <div>
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded-full mb-2">Sedang Berlangsung</span>
                                <a href="{{ route('activities.show', $activity) }}" class="text-2xl font-bold text-gray-900 hover:text-blue-600 transition">{{ $activity->title }}</a>
                                <p class="text-sm text-gray-500 mt-1"><i class="fas fa-sitemap mr-1"></i> {{ $activity->division->name }} <span class="mx-2">&bull;</span> <i class="fas fa-map-marker-alt mr-1"></i> {{ $activity->location }}</p>
                                <p class="text-gray-600 mt-4 text-sm leading-relaxed">{{ Str::limit($activity->description, 200) }}</p>
                            </div>
                            <div class="mt-auto pt-4 text-right text-sm text-gray-500">
                                Menampilkan {{ $loop->iteration }} dari {{ $loop->count }} kegiatan hari ini
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <template x-if="totalSlides > 1">
            <div>
                <button @click="activeSlide = (activeSlide === 1) ? totalSlides : activeSlide - 1" class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/50 hover:bg-white rounded-full w-10 h-10 shadow-md"><i class="fas fa-chevron-left"></i></button>
                <button @click="activeSlide = (activeSlide === totalSlides) ? 1 : activeSlide + 1" class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/50 hover:bg-white rounded-full w-10 h-10 shadow-md"><i class="fas fa-chevron-right"></i></button>
            </div>
        </template>
    </div>
    @endif

    {{-- Bagian Akan Datang & Selesai dengan Scroll --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow"
             x-data="{ listEl: null, canScrollUp: false, canScrollDown: false,
                 init() {
                     this.listEl = this.$refs.completedList;
                     this.checkScroll();
                     new ResizeObserver(() => this.checkScroll()).observe(this.listEl);
                 },
                 checkScroll() {
                     if (!this.listEl) return;
                     this.canScrollUp = this.listEl.scrollTop > 0;
                     this.canScrollDown = this.listEl.scrollHeight > this.listEl.clientHeight && Math.ceil(this.listEl.scrollTop) < this.listEl.scrollHeight - this.listEl.clientHeight;
                 }
             }">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Selesai</h3>
                <div class="space-x-2" x-show="canScrollUp || canScrollDown">
                    <button @click="listEl.scrollBy({ top: -92, behavior: 'smooth' })" :disabled="!canScrollUp" class="bg-gray-200 rounded-full w-8 h-8 disabled:opacity-30 transition"><i class="fas fa-chevron-up"></i></button>
                    <button @click="listEl.scrollBy({ top: 92, behavior: 'smooth' })" :disabled="!canScrollDown" class="bg-gray-200 rounded-full w-8 h-8 disabled:opacity-30 transition"><i class="fas fa-chevron-down"></i></button>
                </div>
            </div>
            <div x-ref="completedList" @scroll.debounce.100ms="checkScroll()" class="space-y-4 max-h-[24.5rem] overflow-y-auto scrollbar-hide">
                @forelse($completedActivities as $activity)
                    <div class="flex space-x-4 p-3 rounded-lg border border-l-4" style="border-left-color: {{ $activity->division->color ?? '#cccccc' }}">
                        <div class="w-24 h-16 rounded-md overflow-hidden flex-shrink-0">
                            @if($activity->photos->isNotEmpty())
                                <img src="{{ Storage::url($activity->photos->first()->path) }}" alt="Foto {{ $activity->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center"><i class="fas fa-image text-gray-400"></i></div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <a href="{{ route('activities.show', $activity) }}" class="font-medium text-gray-700 hover:text-blue-600">{{ Str::limit($activity->title, 40) }}</a>
                            <p class="text-sm text-gray-500">{{ $activity->division->name }}</p>
                            <p class="text-xs text-gray-400">{{ $activity->date->format('d M Y') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada kegiatan yang selesai.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow"
             x-data="{ listEl: null, canScrollUp: false, canScrollDown: false,
                 init() {
                     this.listEl = this.$refs.upcomingList;
                     this.checkScroll();
                     new ResizeObserver(() => this.checkScroll()).observe(this.listEl);
                 },
                 checkScroll() {
                     if (!this.listEl) return;
                     this.canScrollUp = this.listEl.scrollTop > 0;
                     this.canScrollDown = this.listEl.scrollHeight > this.listEl.clientHeight && Math.ceil(this.listEl.scrollTop) < this.listEl.scrollHeight - this.listEl.clientHeight;
                 }
             }">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Akan Datang</h3>
                <div class="space-x-2" x-show="canScrollUp || canScrollDown">
                    <button @click="listEl.scrollBy({ top: -88, behavior: 'smooth' })" :disabled="!canScrollUp" class="bg-gray-200 rounded-full w-8 h-8 disabled:opacity-30 transition"><i class="fas fa-chevron-up"></i></button>
                    <button @click="listEl.scrollBy({ top: 88, behavior: 'smooth' })" :disabled="!canScrollDown" class="bg-gray-200 rounded-full w-8 h-8 disabled:opacity-30 transition"><i class="fas fa-chevron-down"></i></button>
                </div>
            </div>
            <div x-ref="upcomingList" @scroll.debounce.100ms="checkScroll()" class="space-y-4 max-h-[24.5rem] overflow-y-auto scrollbar-hide">
                @forelse($upcomingActivities as $activity)
                    <div class="flex items-center space-x-4 p-3 rounded-lg border border-l-4" style="border-left-color: {{ $activity->division->color ?? '#cccccc' }}">
                        <div class="text-center w-12 flex-shrink-0">
                            <p class="text-sm font-bold text-gray-500">{{ $activity->date->format('M') }}</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $activity->date->format('d') }}</p>
                        </div>
                        <div class="flex-1">
                            <a href="{{ route('activities.show', $activity) }}" class="font-medium text-gray-900 hover:text-blue-600">{{ $activity->title }}</a>
                            <p class="text-sm text-gray-500">{{ $activity->division->name }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">Tidak ada kegiatan yang dijadwalkan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection