<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['sale_id', 'medication_id', 'amount', 'unit_price', 'subtotal'])]
class SaleDetail extends Model
{
    protected $table = 'sales_detail';

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function medicine(): BelongsTo
    {
        // La columna se llama medication_id
        return $this->belongsTo(Medicine::class, 'medication_id');
    }
}
