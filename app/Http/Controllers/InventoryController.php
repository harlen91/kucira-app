<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::latest()->paginate(20);
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        return view('inventories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')->with('success', 'Stok bahan berhasil ditambahkan!');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')->with('success', 'Stok bahan berhasil diperbarui!');
    }

    public function destroy(Inventory $inventory)
    {
        try {
            $inventory->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Stok bahan tidak dapat dihapus karena masih terhubung dengan layanan.');
        }

        return redirect()->route('inventories.index')->with('success', 'Stok bahan berhasil dihapus!');
    }
}
