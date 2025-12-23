<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Data Aset</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))
            <div class="p-3 rounded-lg bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->has('delete'))
            <div class="p-3 rounded-lg bg-red-50 text-red-700">{{ $errors->first('delete') }}</div>
        @endif

        <div class="text-right">
            <a href="{{ route('admin.assets.create') }}"
               class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                + Tambah
            </a>
        </div>

        <div class="bg-white rounded-xl shadow p-4">
            <form class="flex flex-col md:flex-row gap-2 md:items-center">
                <input name="q" value="{{ $q }}"
                       class="w-full md:w-1/2 rounded-lg border-gray-300"
                       placeholder="Cari nama/kode/serial...">

                <select name="status" class="w-full md:w-56 rounded-lg border-gray-300">
                    <option value="">Semua Status</option>
                    @foreach(['AVAILABLE','BORROWED','MAINTENANCE','LOST'] as $s)
                        <option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Filter</button>
                    <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 rounded-lg border">Reset</a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-5 border-b font-semibold">Daftar Aset</div>

            <div class="divide-y">
                @forelse($assets as $a)
                    <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <div class="font-semibold">{{ $a->name }} <span class="text-gray-500">({{ $a->code }})</span></div>
                            <div class="text-sm text-gray-600">
                                Kategori: {{ $a->category->name ?? '-' }}
                                • Lokasi: {{ $a->location->name ?? '-' }}
                                @if($a->serial_number) • SN: {{ $a->serial_number }} @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-sm
                                @if($a->status==='AVAILABLE') bg-green-100 text-green-700
                                @elseif($a->status==='BORROWED') bg-indigo-100 text-indigo-700
                                @elseif($a->status==='MAINTENANCE') bg-yellow-100 text-yellow-700
                                @else bg-red-100 text-red-700 @endif
                            ">
                                {{ $a->status }}
                            </span>

                            <a class="px-3 py-2 rounded-lg border hover:bg-gray-50"
                               href="{{ route('admin.assets.edit', $a) }}">Edit</a>

                            <form method="POST" action="{{ route('admin.assets.destroy', $a) }}"
                                  onsubmit="event.preventDefault();
                                            Swal.fire({
                                                title: 'Are you sure?',
                                                text: 'You won\'t be able to revert this!',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#d33',
                                                cancelButtonColor: '#3085d6',
                                                confirmButtonText: 'Yes, delete it!'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    this.submit();
                                                }
                                            });">
                                @csrf @method('DELETE')
                                <button class="px-3 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-gray-600">Belum ada data aset.</div>
                @endforelse
            </div>
        </div>

        <div>{{ $assets->links() }}</div>
    </div>
</x-app-layout>
