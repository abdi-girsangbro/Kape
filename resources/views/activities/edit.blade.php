@extends($layout)

@section('title', 'Edit Kegiatan - ' . $activity->title)
@section('page-title', 'Edit Kegiatan')
@section('page-description', 'Perbarui detail kegiatan yang sudah ada.')

@section('content')
<div class="p-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold text-gray-900">Edit: {{ $activity->title }}</h2>
            </div>
            
            @php
                $standardTypes = ['Rapat', 'Kunjungan', 'Aksi Lapangan', 'Pelatihan', 'Koordinasi'];
                $currentType = old('type', $activity->type);
                $isOtherType = !in_array($currentType, $standardTypes);
            @endphp

            <form method="POST" action="{{ route('activities.update', $activity) }}" class="p-6 space-y-6" 
                  x-data="{ selectedType: '{{ $isOtherType ? 'Lainnya' : $currentType }}', isUntilFinished: {{ old('is_until_finished', $activity->end_time === null ? 'true' : 'false') }} }">
                @csrf
                @method('PUT')

                {{-- Judul & Divisi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Kegiatan *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $activity->title) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="division_id" class="block text-sm font-medium text-gray-700 mb-2">Divisi *</label>
                        <select id="division_id" name="division_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ old('division_id', $activity->division_id) == $division->id ? 'selected' : '' }}>
                                {{ $division->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea id="description" name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('description', $activity->description) }}</textarea>
                </div>

                {{-- Tanggal & Waktu --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                        <input type="date" id="date" name="date" value="{{ old('date', $activity->date->format('Y-m-d')) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai *</label>
                                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', $activity->start_time ? \Carbon\Carbon::parse($activity->start_time)->format('H:i') : '') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                            <div x-show="!isUntilFinished">
                                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai</label>
                                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', $activity->end_time ? \Carbon\Carbon::parse($activity->end_time)->format('H:i') : '') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_until_finished" id="is_until_finished" value="1" x-model="isUntilFinished" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                            <label for="is_until_finished" class="ml-2 block text-sm text-gray-900">Sampai Selesai</label>
                        </div>
                    </div>
                </div>

                {{-- Jenis Kegiatan & Lainnya --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Jenis *</label>
                        <select id="type" name="type" x-model="selectedType" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach($standardTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                            <option value="Lainnya">Lainnya...</option>
                        </select>
                    </div>
                    <div x-show="selectedType === 'Lainnya'" x-transition style="display: none;">
                        <label for="type_other" class="block text-sm font-medium text-gray-700 mb-2">Sebutkan Jenis Lainnya *</label>
                        <input type="text" id="type_other" name="type_other" value="{{ old('type_other', $isOtherType ? $activity->type : '') }}" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Seminar, Lomba">
                    </div>
                </div>

                {{-- Lokasi, Status, Peserta --}}
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $activity->location) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select id="status" name="status" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        <option value="Terjadwal" {{ old('status', $activity->status) == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="Selesai" {{ old('status', $activity->status) == 'Selesai' ? 'selected' : '' }}>Selesai (Manual)</option>
                        <option value="Dibatalkan" {{ old('status', $activity->status) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-2 pt-6 border-t">
                    <a href="{{ route('activities.show', $activity) }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection