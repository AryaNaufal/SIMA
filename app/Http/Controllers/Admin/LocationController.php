<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::latest()->paginate(10);
        return view('admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'building' => ['nullable','string','max:120'],
            'floor' => ['nullable','string','max:50'],
        ]);

        Location::create($data);

        return redirect()->route('admin.locations.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'building' => ['nullable','string','max:120'],
            'floor' => ['nullable','string','max:50'],
        ]);

        $location->update($data);

        return redirect()->route('admin.locations.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        if ($location->assets()->exists()) {
            return back()->withErrors(['delete' => 'Lokasi masih digunakan oleh aset.']);
        }

        $location->delete();
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
