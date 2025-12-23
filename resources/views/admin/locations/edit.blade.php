<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Lokasi</h2></x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium">Nama</label>
                    <input name="name" value="{{ old('name', $location->name) }}" class="mt-1 w-full rounded-lg border-gray-300">
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Gedung</label>
                        <input name="building" value="{{ old('building', $location->building) }}" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Lantai</label>
                        <input name="floor" value="{{ old('floor', $location->floor) }}" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.locations.index') }}" class="px-4 py-2 rounded-lg border">Kembali</a>
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
