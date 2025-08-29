@extends($layout)

@section('title', 'Tambah Kegiatan - SiKegiatan')
@section('page-title', auth()->user()->isAdmin() ? 'Tambah Kegiatan Baru' : 'Ajukan Kegiatan Baru')
@section('page-description', auth()->user()->isAdmin() ? 'Tambahkan kegiatan baru ke sistem' : 'Ajukan kegiatan baru untuk persetujuan administrator')

@section('content')
<div class="p-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">
                        {{ auth()->user()->isAdmin() ? 'Tambah Kegiatan Baru' : 'Ajukan Kegiatan Baru' }}
                    </h2>
                    <a href="{{ route('activities.index') }}" class="text-gray-600 hover:text-gray-900"><i class="fas fa-times text-xl"></i></a>
                </div>
            </div>

            @if(auth()->user()->role === 'pengguna')
            <div class="mx-6 mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-yellow-400 mr-3"></i>
                    <span class="text-yellow-800">
                        Kegiatan yang Anda ajukan akan menunggu persetujuan dari administrator sebelum ditampilkan di sistem.
                    </span>
                </div>
            </div>
            @endif

            @if(auth()->user()->role === 'admin')
            <div class="mx-6 mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-400 mr-3"></i>
                    <span class="text-green-800">
                        Sebagai administrator, kegiatan yang Anda buat akan langsung disetujui dan ditampilkan di sistem.
                    </span>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('activities.store') }}" class="p-6 space-y-6" 
                  x-data="{ selectedType: '{{ old('type') }}', isUntilFinished: {{ old('is_until_finished', 'false') ? 'true' : 'false' }} }">
                @csrf

                {{-- Judul & Divisi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Kegiatan *</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Masukkan judul kegiatan" required>
                        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="division_id" class="block text-sm font-medium text-gray-700 mb-2">Divisi *</label>
                        <select id="division_id" name="division_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                            <option value="">Pilih Divisi</option>
                            @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                            @endforeach
                        </select>
                        @error('division_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea id="description" name="description" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Deskripsi detail kegiatan" required>{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Tanggal & Waktu --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                        <input type="date" id="date" name="date" value="{{ old('date') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        @error('date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai *</label>
                                <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                                @error('start_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div x-show="!isUntilFinished">
                                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai</label>
                                <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}" class="w-full border border-gray-300 rounded-md px-3 py-2">
                                @error('end_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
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
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Kegiatan *</label>
                        <select id="type" name="type" x-model="selectedType" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Rapat">Rapat</option>
                            <option value="Kunjungan">Kunjungan</option>
                            <option value="Aksi Lapangan">Aksi Lapangan</option>
                            <option value="Pelatihan">Pelatihan</option>
                            <option value="Koordinasi">Koordinasi</option>
                            <option value="Lainnya">Lainnya...</option>
                        </select>
                        @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div x-show="selectedType === 'Lainnya'" x-transition style="display: none;">
                        <label for="type_other" class="block text-sm font-medium text-gray-700 mb-2">Sebutkan Jenis Lainnya *</label>
                        <input type="text" id="type_other" name="type_other" value="{{ old('type_other') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Contoh: Seminar">
                        @error('type_other') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Lokasi & Peserta --}}
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Lokasi pelaksanaan" required>
                    @error('location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Peserta</label>
                    <div id="participants-container" class="space-y-2">
                        @php $participants = old('participants', ['']); @endphp
                        @foreach($participants as $index => $participant)
                        <div class="flex space-x-2 participant-row">
                            <input type="text" name="participants[]" value="{{ $participant }}" class="flex-1 border border-gray-300 rounded-md px-3 py-2" placeholder="Peserta {{ $index + 1 }}">
                            @if($index > 0)
                            <button type="button" onclick="removeParticipant(this)" class="px-3 py-2 bg-red-100 text-red-600 rounded-md hover:bg-red-200"><i class="fas fa-times"></i></button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addParticipant()" class="mt-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200"><i class="fas fa-plus mr-2"></i>Tambah Peserta</button>
                </div>

                <div class="flex justify-end space-x-2 pt-6 border-t">
                    <a href="{{ route('activities.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">{{ auth()->user()->isAdmin() ? 'Tambah Kegiatan' : 'Ajukan Kegiatan' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addParticipant() {
    const container = document.getElementById('participants-container');
    const participantCount = container.children.length + 1;
    
    const newRow = document.createElement('div');
    newRow.className = 'flex space-x-2 participant-row';
    newRow.innerHTML = `
        <input type="text" name="participants[]" class="flex-1 border border-gray-300 rounded-md px-3 py-2" placeholder="Peserta ${participantCount}">
        <button type="button" onclick="removeParticipant(this)" class="px-3 py-2 bg-red-100 text-red-600 rounded-md hover:bg-red-200"><i class="fas fa-times"></i></button>
    `;
    
    container.appendChild(newRow);
}

function removeParticipant(button) {
    button.parentElement.remove();
}
</script>
@endpush