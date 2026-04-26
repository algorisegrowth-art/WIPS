<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class DashboardController extends Controller
{
    public function index()
    {
        $allInventory = Inventory::all();

        // Total jenis pupuk
        $totalJenisPupuk = $allInventory->count();

        // Total stok tersedia (semua stok dijumlah)
        $totalStok = $allInventory->sum('stock');

        // Item yang stoknya menipis (stock <= safe_limit)
        $itemMenipis = $allInventory->filter(fn($item) => $item->getMenipis());
        $stokMenipis = $itemMenipis->count();

        // Estimasi nilai stok (harga × stok tiap item)
        $estimasiNilai = $allInventory->sum(fn($item) => $item->price * $item->stock);

        // Data peringatan untuk ditampilkan di list
        $peringatanStok = $itemMenipis->map(fn($item) => [
            'nama'  => $item->product_name,
            'sisa'  => $item->stock,
            'satuan' => $item->unit,
            'batas' => $item->safe_limit,
        ])->values();

        return view('dashboard', compact(
            'totalJenisPupuk',
            'totalStok',
            'stokMenipis',
            'estimasiNilai',
            'peringatanStok',
        ));
    }
}
