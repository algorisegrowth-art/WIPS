<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Inventory::query();

        if ($request->filled('search')) {
            $query->where('product_name', 'like', '%' . $request->search . '%');
        }

        $inventory = $query->orderBy('product_name')->get();

        return view('inventory.index', compact('inventory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventory.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category'    => 'required|in:Subsidi,Non-Subsidi',
            'price'       => 'required|integer|min:0',
            'unit'      => 'required|string|max:50',
            'stock'        => 'required|integer|min:0',
            'safe_limit'  => 'required|integer|min:0',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventaris.index')
            ->with('success', 'Pupuk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', ['inventory' => $inventory]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category'    => 'required|in:Subsidi,Non-Subsidi',
            'price'       => 'required|integer|min:0',
            'unit'      => 'required|string|max:50',
            'stock'        => 'required|integer|min:0',
            'safe_limit'  => 'required|integer|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventaris.index')
            ->with('success', 'Data pupuk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventaris.index')
            ->with('success', 'Pupuk berhasil dihapus.');
    }

    /**
     * Tambah stok (barang masuk)
     */
    public function stockIn(Request $request, Inventory $inventory)
    {
        $request->validate(['stock' => 'required|integer|min:1']);

        $inventory->increment('stock', $request->stock);

        return redirect()->route('inventaris.index')
            ->with('success', "Stok {$inventory->product_name} berhasil ditambah.");
    }

    /**
     * Kurangi stok (barang keluar / penjualan)
     */
    public function stockOut(Request $request, Inventory $inventory)
    {
        $request->validate(['stock' => 'required|integer|min:1']);

        if ($request->stock > $inventory->stock) {
            return redirect()->route('inventaris.index')
                ->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $inventory->decrement('stock', $request->stock);

        return redirect()->route('inventaris.index')
            ->with('success', "Stok {$inventory->product_name} berhasil dikurangi.");
    }
}
