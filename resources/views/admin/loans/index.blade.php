<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Approval Peminjaman</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))
            <div class="p-3 rounded-lg bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-3 rounded-lg bg-red-50 text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="bg-white rounded-xl shadow p-4">
            <form class="flex flex-col md:flex-row gap-2 md:items-center">
                <input name="q" value="{{ $q }}" class="w-full md:w-1/2 rounded-lg border-gray-300"
                       placeholder="Cari aset / user...">

                <select name="status" class="w-full md:w-64 rounded-lg border-gray-300">
                    <option value="">Semua Status</option>
                    @foreach(['REQUESTED','APPROVED','REJECTED','BORROWED','RETURNED','CANCELED'] as $s)
                        <option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Filter</button>
                    <a href="{{ route('admin.loans.index') }}" class="px-4 py-2 rounded-lg border">Reset</a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-5 border-b font-semibold">Daftar Permintaan</div>

            <div class="divide-y">
                @forelse($loans as $loan)
                    <div class="p-5 space-y-3">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                            <div>
                                <div class="font-semibold">
                                    {{ $loan->asset->name }} <span class="text-gray-500">({{ $loan->asset->code }})</span>
                                </div>
                                <div class="text-sm text-gray-600">
                                    Peminjam: <span class="font-medium">{{ $loan->user->name }}</span> ({{ $loan->user->email }})
                                    • Periode: {{ $loan->start_at->format('d M Y H:i') }} – {{ $loan->end_at->format('d M Y H:i') }}
                                </div>
                                @if($loan->purpose)
                                    <div class="text-sm text-gray-700 mt-1">Keperluan: {{ $loan->purpose }}</div>
                                @endif
                                @if($loan->reject_reason)
                                    <div class="text-sm text-red-700 mt-1">Alasan ditolak: {{ $loan->reject_reason }}</div>
                                @endif
                                @if($loan->is_overdue)
                                    <div class="text-sm text-red-700 mt-1 font-semibold">OVERDUE</div>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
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
                            </div>
                        </div>

                        {{-- Tombol aksi sesuai status --}}
                        <div class="flex flex-col md:flex-row gap-2">
                            @if($loan->status === 'REQUESTED')
                                <form method="POST" action="{{ route('admin.loans.approve', $loan) }}">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" class="flex-1">
                                    @csrf
                                    <div class="flex flex-col md:flex-row gap-2">
                                        <input name="reject_reason" class="w-full rounded-lg border-gray-300"
                                               placeholder="Alasan penolakan..." required>
                                        <button class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                                            Reject
                                        </button>
                                    </div>
                                </form>
                            @endif

                            @if($loan->status === 'APPROVED')
                                <form method="POST" action="{{ route('admin.loans.handover', $loan) }}"
                                      onsubmit="event.preventDefault();
                                            Swal.fire({
                                                title: 'Konfirmasi Serah Terima',
                                                text: 'Anda yakin ingin mengkonfirmasi serah terima aset ini?',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Ya, Serah Terima!'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    this.submit();
                                                }
                                            });">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                                        Serah Terima (Borrowed)
                                    </button>
                                </form>
                            @endif

                            @if($loan->status === 'BORROWED')
                                <form method="POST" action="{{ route('admin.loans.returned', $loan) }}"
                                      onsubmit="event.preventDefault();
                                            Swal.fire({
                                                title: 'Konfirmasi Pengembalian',
                                                text: 'Anda yakin ingin menandai aset ini sudah dikembalikan?',
                                                icon: 'info',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Ya, Sudah Dikembalikan!'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    this.submit();
                                                }
                                            });">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">
                                        Tandai Dikembalikan (Returned)
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="text-xs text-gray-500">
                            @if($loan->approver)
                                Approver: {{ $loan->approver->name }} •
                            @endif
                            Dibuat: {{ $loan->created_at->format('d M Y H:i') }}
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-gray-600">Belum ada data peminjaman.</div>
                @endforelse
            </div>
        </div>

        <div>{{ $loans->links() }}</div>
    </div>
</x-app-layout>
