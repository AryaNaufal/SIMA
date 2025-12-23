<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Peminjaman Saya</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))
            <div class="p-3 rounded-lg bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-3 rounded-lg bg-red-50 text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="text-right">
            <a href="{{ route('loans.create') }}"
               class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                + Ajukan
            </a>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-5 border-b font-semibold">Riwayat Peminjaman</div>

            <div class="divide-y">
                @forelse($loans as $loan)
                    <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <div class="font-semibold">
                                {{ $loan->asset->name }}
                                <span class="text-gray-500">({{ $loan->asset->code }})</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                Periode: {{ $loan->start_at->format('d M Y H:i') }} – {{ $loan->end_at->format('d M Y H:i') }}
                                @if($loan->approver) • Approver: {{ $loan->approver->name }} @endif
                            </div>

                            @if($loan->reject_reason)
                                <div class="text-sm text-red-700 mt-1">Alasan ditolak: {{ $loan->reject_reason }}</div>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            @php
                                $badge = match($loan->status) {
                                    'REQUESTED' => 'bg-gray-100 text-gray-700',
                                    'APPROVED'  => 'bg-green-100 text-green-700',
                                    'REJECTED'  => 'bg-red-100 text-red-700',
                                    'BORROWED'  => 'bg-indigo-100 text-indigo-700',
                                    'RETURNED'  => 'bg-slate-100 text-slate-700',
                                    'CANCELED'  => 'bg-yellow-100 text-yellow-700',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                            @endphp

                            <span class="px-3 py-1 rounded-full text-sm {{ $badge }}">{{ $loan->status }}</span>

                            @if($loan->is_overdue)
                                <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">Overdue</span>
                            @endif

                            <a href="{{ route('loans.show', $loan) }}"
                               class="px-3 py-2 rounded-lg border hover:bg-gray-50">
                                Detail
                            </a>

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
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-gray-600">Belum ada peminjaman.</div>
                @endforelse
            </div>
        </div>

        <div>{{ $loans->links() }}</div>
    </div>
</x-app-layout>
