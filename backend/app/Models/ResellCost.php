<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResellCost extends Model
{
    protected $fillable = [
        'resell_id',
        'description',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function resell(): BelongsTo
    {
        return $this->belongsTo(Resell::class);
    }
}