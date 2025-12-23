<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Monitoring Aset
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow p-5">
                    <div class="text-sm text-gray-500">Aset Tersedia</div>
                    <div class="text-3xl font-bold">{{ $assetAvailable }}</div>
                </div>
                <div class="bg-white rounded-xl shadow p-5">
                    <div class="text-sm text-gray-500">Sedang Dipinjam</div>
                    <div class="text-3xl font-bold">{{ $assetBorrowed }}</div>
                </div>
                <div class="bg-white rounded-xl shadow p-5">
                    <div class="text-sm text-gray-500">Permintaan Baru</div>
                    <div class="text-3xl font-bold">{{ $loanRequested }}</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold">Overdue (Melewati Batas)</h3>
                    <span class="text-sm text-gray-500">Sekarang: {{ now()->format('d M Y H:i') }}</span>
                </div>

                @if($overdueLoans->isEmpty())
                    <div class="text-sm text-gray-600">Tidak ada pinjaman overdue.</div>
                @else
                    <div class="space-y-3">
                        @foreach($overdueLoans as $loan)
                            <div class="flex items-center justify-between border rounded-lg p-3">
                                <div>
                                    <div class="font-semibold">{{ $loan->asset->name }} ({{ $loan->asset->code }})</div>
                                    <div class="text-sm text-gray-600">
                                        Peminjam: {{ $loan->user->name }} • Batas: {{ $loan->end_at->format('d M Y H:i') }}
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">Overdue</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="font-semibold mb-3">Aktivitas Terbaru</h3>
                <div class="space-y-2">
                    @foreach($latestLogs as $log)
                        <div class="text-sm text-gray-700 border-b pb-2">
                            <span class="font-semibold">{{ $log->action }}</span>
                            • {{ optional($log->loan->asset)->name ?? '-' }}
                            <span class="text-gray-500">({{ $log->created_at->diffForHumans() }})</span>
                            @if($log->note)
                                <div class="text-gray-600">{{ $log->note }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
