<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'unit_id',
        'name',
        'stock_quantity',
        'minimum_stock',
        'is_imported',
        'currency_code'
    ];

    // Relasi ke satuan bahan
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    // Riwayat perubahan stok
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Daftar harga dari supplier
    public function supplierPrices()
    {
        return $this->hasMany(SupplierPrice::class);
    }
}
