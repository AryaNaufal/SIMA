<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use Illuminate\Http\Request;

class AssetCategoryController extends Controller
{
    public function index()
    {
        $categories = AssetCategory::latest()->paginate(10);
        return view('admin.asset-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.asset-categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:asset_categories,name'],
            'description' => ['nullable','string','max:2000'],
        ]);

        AssetCategory::create($data);

        return redirect()->route('admin.asset-categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(AssetCategory $asset_category)
    {
        return view('admin.asset-categories.edit', ['category' => $asset_category]);
    }

    public function update(Request $request, AssetCategory $asset_category)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:asset_categories,name,'.$asset_category->id],
            'description' => ['nullable','string','max:2000'],
        ]);

        $asset_category->update($data);

        return redirect()->route('admin.asset-categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(AssetCategory $asset_category)
    {
        if ($asset_category->assets()->exists()) {
            return back()->withErrors(['delete' => 'Kategori masih digunakan oleh aset.']);
        }

        $asset_category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
