<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ajukan Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow p-6">
                <form method="POST" action="{{ route('loans.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Aset (yang tersedia)</label>
                        <select name="asset_id" class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- pilih --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" @selected(old('asset_id')==$asset->id)>
                                    {{ $asset->name }} ({{ $asset->code }})
                                    — {{ $asset->category->name ?? '-' }}
                                    — {{ $asset->location->name ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mulai</label>
                            <input type="datetime-local" name="start_at" value="{{ old('start_at') }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error('start_at') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Selesai</label>
                            <input type="datetime-local" name="end_at" value="{{ old('end_at') }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error('end_at') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keperluan</label>
                        <textarea name="purpose" rows="3"
                                  class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Contoh: liputan luar kantor, meeting, event, dsb.">{{ old('purpose') }}</textarea>
                        @error('purpose') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('loans.index') }}" class="px-4 py-2 rounded-lg border">Kembali</a>
                        <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                            Kirim Permintaan
                        </button>
                    </div>
                </form>

                <div class="mt-4 text-sm text-gray-500">
                    Catatan: Admin akan memproses permintaanmu. Setelah disetujui, serah-terima dilakukan oleh petugas.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
