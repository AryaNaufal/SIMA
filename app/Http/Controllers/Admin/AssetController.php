<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use Illuminate\Http\Request;

class AssetController extends Controller
{
   public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        $assets = Asset::with(['category','location'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%")
                        ->orWhere('serial_number', 'like', "%{$q}%");
                });
            })
            ->when($status, fn($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.assets.index', compact('assets', 'q', 'status'));
    }

    public function create()
    {
        $categories = AssetCategory::orderBy('name')->get();
        $locations  = Location::orderBy('name')->get();

        return view('admin.assets.create', compact('categories','locations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_category_id' => ['required','exists:asset_categories,id'],
            'location_id' => ['nullable','exists:locations,id'],
            'code' => ['required','string','max:50','unique:assets,code'],
            'name' => ['required','string','max:150'],
            'brand' => ['nullable','string','max:100'],
            'model' => ['nullable','string','max:100'],
            'serial_number' => ['nullable','string','max:100','unique:assets,serial_number'],
            'purchase_year' => ['nullable','integer','min:1990','max:'.now()->year],
            'status' => ['required','in:AVAILABLE,BORROWED,MAINTENANCE,LOST'],
            'notes' => ['nullable','string','max:2000'],
        ]);

        Asset::create($data);

        return redirect()->route('admin.assets.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        $categories = AssetCategory::orderBy('name')->get();
        $locations  = Location::orderBy('name')->get();

        return view('admin.assets.edit', compact('asset','categories','locations'));
    }

    public function update(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'asset_category_id' => ['required','exists:asset_categories,id'],
            'location_id' => ['nullable','exists:locations,id'],
            'code' => ['required','string','max:50','unique:assets,code,'.$asset->id],
            'name' => ['required','string','max:150'],
            'brand' => ['nullable','string','max:100'],
            'model' => ['nullable','string','max:100'],
            'serial_number' => ['nullable','string','max:100','unique:assets,serial_number,'.$asset->id],
            'purchase_year' => ['nullable','integer','min:1990','max:'.now()->year],
            'status' => ['required','in:AVAILABLE,BORROWED,MAINTENANCE,LOST'],
            'notes' => ['nullable','string','max:2000'],
        ]);

        $asset->update($data);

        return redirect()->route('admin.assets.index')
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $hasActiveLoan = $asset->loans()->whereIn('status', ['REQUESTED','APPROVED','BORROWED'])->exists();
        if ($hasActiveLoan) {
            return back()->withErrors(['delete' => 'Aset memiliki pinjaman aktif, tidak bisa dihapus.']);
        }

        $asset->delete();
        return back()->with('success', 'Aset berhasil dihapus.');
    }
}
