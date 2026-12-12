<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = [
        'currency_code',
        'base_currency',
        'exchange_rate',
        'source',
        'recorded_at'
    ];

    public function supplierPrices()
    {
        return $this->hasMany(SupplierPrice::class);
    }
}
