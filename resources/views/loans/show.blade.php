<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Detail Peminjaman</h2>
            <a href="{{ route('loans.index') }}" class="px-4 py-2 rounded-lg border">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))
            <div class="p-3 rounded-lg bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-3 rounded-lg bg-red-50 text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                <div>
                    <div class="text-lg font-semibold">
                        {{ $loan->asset->name }} <span class="text-gray-500">({{ $loan->asset->code }})</span>
                    </div>
                    <div class="text-sm text-gray-600">
                        Kategori: {{ $loan->asset->category->name ?? '-' }}
                        • Lokasi: {{ $loan->asset->location->name ?? '-' }}
                    </div>
                    <div class="text-sm text-gray-600 mt-1">
                        Periode: {{ $loan->start_at->format('d M Y H:i') }} – {{ $loan->end_at->format('d M Y H:i') }}
                    </div>
                    @if($loan->purpose)
                        <div class="text-sm text-gray-700 mt-2">Keperluan: {{ $loan->purpose }}</div>
                    @endif
                    @if($loan->approver)
                        <div class="text-sm text-gray-600 mt-1">Approver: {{ $loan->approver->name }}</div>
                    @endif
                    @if($loan->reject_reason)
                        <div class="text-sm text-red-700 mt-2">Alasan ditolak: {{ $loan->reject_reason }}</div>
                    @endif
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">
                        Status: {{ $loan->status }}
                    </span>
                    @if($loan->is_overdue)
                        <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">Overdue</span>
                    @endif

                    @if(in_array($loan->status, ['REQUESTED','APPROVED']))
                        <form method="POST" action="{{ route('loans.cancel', $loan) }}"
                              onsubmit="event.preventDefault();
                                    Swal.fire({
                                        title: 'Batalkan Permintaan?',
                                        text: 'Anda yakin ingin membatalkan permintaan peminjaman ini?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#d33',
                                        cancelButtonColor: '#3085d6',
                                        confirmButtonText: 'Ya, Batalkan!'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            this.submit();
                                        }
                                    });">
                            @csrf
                            <button class="px-3 py-2 rounded-lg bg-yellow-600 text-white hover:bg-yellow-700">
                            @csrf
                            <button class="px-3 py-2 rounded-lg bg-yellow-600 text-white hover:bg-yellow-700">
                                Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="font-semibold mb-3">Timeline / Riwayat Proses</div>

            <div class="space-y-3">
                @forelse($loan->logs as $log)
                    <div class="border rounded-lg p-3">
                        <div class="flex items-center justify-between">
                            <div class="font-semibold">{{ $log->action }}</div>
                            <div class="text-sm text-gray-500">{{ $log->created_at->format('d M Y H:i') }}</div>
                        </div>
                        @if($log->note)
                            <div class="text-sm text-gray-700 mt-1">{{ $log->note }}</div>
                        @endif
                    </div>
                @empty
                    <div class="text-sm text-gray-600">Belum ada log.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
