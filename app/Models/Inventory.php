<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    // protected $table = 'inventory';

    protected $fillable = [
        'product_name',
        'category',       // 'Subsidi' atau 'Non-Subsidi'
        'price',          // Harga per karung (HET/Jual)
        'unit',         // contoh: 'Karung (50kg)', 'Karung (40kg)'
        'stock',           // jumlah stok saat ini
        'safe_limit',     // minimum stok sebelum peringatan
    ];

    protected $casts = [
        'price'      => 'integer',
        'stock'       => 'integer',
        'safe_limit' => 'integer',
    ];

    /**
     * Apakah stok di bawah atau sama dengan batas aman
     */
    public function getMenipis(): bool
    {
        return $this->stock <= $this->safe_limit;
    }
}
