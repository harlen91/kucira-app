<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $inventories = Inventory::all();
        return view('services.create', compact('inventories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
        ]);

        $service = Service::create($validated);

        // Sync inventories (hanya yang dimiliki tenant aktif)
        $this->syncTenantInventories($service, $request);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function edit(Service $service)
    {
        $inventories = Inventory::all();
        $service->load('inventories');
        return view('services.edit', compact('service', 'inventories'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
        ]);

        $service->update($validated);

        // Sync inventories (hanya yang dimiliki tenant aktif)
        $this->syncTenantInventories($service, $request);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diupdate!');
    }

    public function destroy(Service $service)
    {
        try {
            $service->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena masih digunakan pada riwayat transaksi.');
        }

        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus!');
    }

    private function syncTenantInventories(Service $service, Request $request): void
    {
        if (!$request->has('inventories') || !is_array($request->inventories)) {
            $service->inventories()->detach();
            return;
        }

        $requested = [];
        foreach ($request->inventories as $invId => $usage) {
            if (is_numeric($usage) && (float) $usage > 0) {
                $requested[(int) $invId] = ['usage_qty' => (float) $usage];
            }
        }

        if (empty($requested)) {
            $service->inventories()->detach();
            return;
        }

        $allowedIds = Inventory::whereIn('id', array_keys($requested))->pluck('id')->all();
        $syncData = array_intersect_key($requested, array_flip($allowedIds));

        $service->inventories()->sync($syncData);
    }
}
