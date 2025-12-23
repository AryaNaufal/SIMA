<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Lokasi</h2></x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium">Nama</label>
                    <input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-lg border-gray-300">
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Gedung</label>
                        <input name="building" value="{{ old('building') }}" class="mt-1 w-full rounded-lg border-gray-300">
                        @error('building') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Lantai</label>
                        <input name="floor" value="{{ old('floor') }}" class="mt-1 w-full rounded-lg border-gray-300">
                        @error('floor') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.locations.index') }}" class="px-4 py-2 rounded-lg border">Batal</a>
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
