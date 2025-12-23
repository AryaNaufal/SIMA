<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Loan;
use App\Models\LoanLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanApprovalController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $q = $request->string('q')->toString();

        $loans = Loan::with(['asset.category','asset.location','user','approver'])
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($q, function ($query) use ($q) {
                $query->whereHas('asset', fn($a) => $a->where('name','like',"%{$q}%")->orWhere('code','like',"%{$q}%"))
                      ->orWhereHas('user', fn($u) => $u->where('name','like',"%{$q}%")->orWhere('email','like',"%{$q}%"));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.loans.index', compact('loans','status','q'));
    }

    public function approve(Loan $loan)
    {
        if ($loan->status !== 'REQUESTED') {
            return back()->withErrors(['status' => 'Hanya REQUESTED yang bisa di-approve.']);
        }

        DB::transaction(function () use ($loan) {
            $asset = Asset::lockForUpdate()->findOrFail($loan->asset_id);

            if ($asset->status !== 'AVAILABLE') {
                throw ValidationException::withMessages(['asset' => 'Aset tidak tersedia.']);
            }

            $loan->update([
                'status' => 'APPROVED',
                'approved_by' => Auth::id(),
            ]);

            LoanLog::create([
                'loan_id' => $loan->id,
                'actor_id' => Auth::id(),
                'action' => 'APPROVED',
                'note' => 'Permintaan disetujui.',
            ]);
        });

        return back()->with('success', 'Pinjaman disetujui.');
    }

    public function reject(Request $request, Loan $loan)
    {
        $request->validate(['reject_reason' => ['required','string','max:1000']]);

        if ($loan->status !== 'REQUESTED') {
            return back()->withErrors(['status' => 'Hanya REQUESTED yang bisa ditolak.']);
        }

        $loan->update([
            'status' => 'REJECTED',
            'approved_by' => Auth::id(),
            'reject_reason' => $request->reject_reason,
        ]);

        LoanLog::create([
            'loan_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'REJECTED',
            'note' => $request->reject_reason,
        ]);

        return back()->with('success', 'Pinjaman ditolak.');
    }

    public function handover(Loan $loan)
    {
        if ($loan->status !== 'APPROVED') {
            return back()->withErrors(['status' => 'Hanya APPROVED yang bisa diserahterimakan.']);
        }

        DB::transaction(function () use ($loan) {
            $asset = Asset::lockForUpdate()->findOrFail($loan->asset_id);

            $asset->update(['status' => 'BORROWED']);

            $loan->update([
                'status' => 'BORROWED',
                'borrowed_at' => now(),
            ]);

            LoanLog::create([
                'loan_id' => $loan->id,
                'actor_id' => Auth::id(),
                'action' => 'BORROWED',
                'note' => 'Aset diserahkan ke peminjam.',
            ]);
        });

        return back()->with('success', 'Serah terima berhasil.');
    }

    public function markReturned(Loan $loan)
    {
        if ($loan->status !== 'BORROWED') {
            return back()->withErrors(['status' => 'Hanya BORROWED yang bisa dikembalikan.']);
        }

        DB::transaction(function () use ($loan) {
            $asset = Asset::lockForUpdate()->findOrFail($loan->asset_id);

            $asset->update(['status' => 'AVAILABLE']);

            $loan->update([
                'status' => 'RETURNED',
                'returned_at' => now(),
            ]);

            LoanLog::create([
                'loan_id' => $loan->id,
                'actor_id' => Auth::id(),
                'action' => 'RETURNED',
                'note' => 'Aset dikembalikan.',
            ]);
        });

        return back()->with('success', 'Pengembalian tercatat.');
    }
}
