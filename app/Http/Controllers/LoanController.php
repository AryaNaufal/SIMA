<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Loan;
use App\Models\LoanLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['asset','approver'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $assets = Asset::with(['category','location'])
            ->where('status', 'AVAILABLE')
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_id' => ['required','exists:assets,id'],
            'start_at' => ['required','date'],
            'end_at'   => ['required','date','after:start_at'],
            'purpose'  => ['nullable','string','max:1000'],
        ]);

        DB::transaction(function () use ($data) {
            $asset = Asset::lockForUpdate()->findOrFail($data['asset_id']);

            if ($asset->status !== 'AVAILABLE') {
                abort(422, 'Aset tidak tersedia.');
            }

            $overlap = Loan::where('asset_id', $asset->id)
                ->whereIn('status', ['REQUESTED','APPROVED','BORROWED'])
                ->where(function($q) use ($data) {
                    $q->whereBetween('start_at', [$data['start_at'], $data['end_at']])
                      ->orWhereBetween('end_at', [$data['start_at'], $data['end_at']])
                      ->orWhere(function($q2) use ($data) {
                          $q2->where('start_at', '<=', $data['start_at'])
                             ->where('end_at', '>=', $data['end_at']);
                      });
                })
                ->exists();

            if ($overlap) {
                abort(422, 'Jadwal peminjaman bentrok untuk aset ini.');
            }

            $loan = Loan::create([
                'asset_id' => $asset->id,
                'user_id' => Auth::id(),
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
                'purpose' => $data['purpose'] ?? null,
                'status' => 'REQUESTED',
            ]);

            LoanLog::create([
                'loan_id' => $loan->id,
                'actor_id' => Auth::id(),
                'action' => 'REQUESTED',
                'note' => 'User mengajukan peminjaman.',
            ]);
        });

        return redirect()->route('loans.index')->with('success', 'Permintaan peminjaman berhasil dikirim.');
    }

    public function show(Loan $loan)
    {
        abort_unless($loan->user_id === Auth::id(), 403);

        $loan->load([
            'asset.category',
            'asset.location',
            'approver',
            'logs' => fn($q) => $q->latest(),
        ]);

        return view('loans.show', compact('loan'));
    }


    public function cancel(Loan $loan)
    {
        abort_unless($loan->user_id === Auth::id(), 403);

        if (!in_array($loan->status, ['REQUESTED','APPROVED'])) {
            return back()->withErrors(['status' => 'Pinjaman tidak bisa dibatalkan.']);
        }

        $loan->update(['status' => 'CANCELED']);

        LoanLog::create([
            'loan_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'CANCELED',
            'note' => 'User membatalkan permintaan.',
        ]);

        return back()->with('success', 'Permintaan dibatalkan.');
    }
}
