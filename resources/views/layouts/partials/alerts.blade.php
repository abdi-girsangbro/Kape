<div class="mb-6 space-y-4">
    @if(session('success'))
        <div class="p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-800 rounded-r-lg">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-800 rounded-r-lg">
            <div class="font-bold mb-2">Terjadi beberapa kesalahan:</div>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>