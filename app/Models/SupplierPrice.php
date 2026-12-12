<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierPrice extends Model
{
     protected $fillable = [
        'supplier_id',
        'ingredient_id',
        'currency_code',
        'unit_price',
        'exchange_rate_id',
        'valid_from',
        'valid_until'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function exchangeRate()
    {
        return $this->belongsTo(ExchangeRate::class);
    }
}
