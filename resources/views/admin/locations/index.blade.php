<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Lokasi Aset</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))
            <div class="p-3 rounded-lg bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->has('delete'))
            <div class="p-3 rounded-lg bg-red-50 text-red-700">{{ $errors->first('delete') }}</div>
        @endif

        <div class="text-right">
            <a href="{{ route('admin.locations.create') }}"
               class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                + Tambah
            </a>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-5 border-b font-semibold">Daftar Lokasi</div>
            <div class="divide-y">
                @forelse($locations as $l)
                    <div class="p-5 flex items-center justify-between">
                        <div>
                            <div class="font-semibold">{{ $l->name }}</div>
                            <div class="text-sm text-gray-600">
                                {{ $l->building ? "Gedung: $l->building" : '' }}
                                {{ $l->floor ? " • Lantai: $l->floor" : '' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a class="px-3 py-2 rounded-lg border hover:bg-gray-50"
                               href="{{ route('admin.locations.edit', $l) }}">Edit</a>

                            <form method="POST" action="{{ route('admin.locations.destroy', $l) }}"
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
                    <div class="p-5 text-gray-600">Belum ada data lokasi.</div>
                @endforelse
            </div>
        </div>

        <div class="mt-4">{{ $locations->links() }}</div>
    </div>
</x-app-layout>
