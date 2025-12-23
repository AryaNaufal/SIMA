<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Aset</h2></x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('admin.assets.update', $asset) }}" class="space-y-4">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Kategori</label>
                        <select name="asset_category_id" class="mt-1 w-full rounded-lg border-gray-300">
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('asset_category_id', $asset->asset_category_id)==$c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('asset_category_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Lokasi</label>
                        <select name="location_id" class="mt-1 w-full rounded-lg border-gray-300">
                            <option value="">-- kosongkan jika tidak ada --</option>
                            @foreach($locations as $l)
                                <option value="{{ $l->id }}" @selected(old('location_id', $asset->location_id)==$l->id)>{{ $l->name }}</option>
                            @endforeach
                        </select>
                        @error('location_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Kode Aset</label>
                        <input name="code" value="{{ old('code', $asset->code) }}" class="mt-1 w-full rounded-lg border-gray-300">
                        @error('code') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Nama Aset</label>
                        <input name="name" value="{{ old('name', $asset->name) }}" class="mt-1 w-full rounded-lg border-gray-300">
                        @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Brand</label>
                        <input name="brand" value="{{ old('brand', $asset->brand) }}" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Model</label>
                        <input name="model" value="{{ old('model', $asset->model) }}" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Tahun Pembelian</label>
                        <input type="number" name="purchase_year" value="{{ old('purchase_year', $asset->purchase_year) }}" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Serial Number</label>
                        <input name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" class="mt-1 w-full rounded-lg border-gray-300">
                        @error('serial_number') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Status</label>
                        <select name="status" class="mt-1 w-full rounded-lg border-gray-300">
                            @foreach(['AVAILABLE','BORROWED','MAINTENANCE','LOST'] as $s)
                                <option value="{{ $s }}" @selected(old('status', $asset->status)===$s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium">Catatan</label>
                    <textarea name="notes" rows="3" class="mt-1 w-full rounded-lg border-gray-300">{{ old('notes', $asset->notes) }}</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 rounded-lg border">Kembali</a>
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
