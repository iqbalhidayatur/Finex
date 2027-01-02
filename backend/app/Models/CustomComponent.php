<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomComponent extends Model
{
    protected $fillable = [
        'custom_calculation_id',
        'name',
        'quantity',
        'price_per_unit',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'price_per_unit' => 'decimal:2',
        ];
    }

    public function customCalculation(): BelongsTo
    {
        return $this->belongsTo(CustomCalculation::class);
    }
}