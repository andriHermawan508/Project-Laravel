<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class transaction_detail extends Model
{
    protected $guarded = [];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(transaction::class, 'transaction_id');
    }
    //
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'harga_satuan',
        'subtotal'
    ];
    //hubungan dengan model product
    Public function product()
    {
        return $this->belongsTo(product::class,'product_id');
    }
}
