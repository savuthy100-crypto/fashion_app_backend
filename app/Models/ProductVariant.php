<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    //
    protected $table = 'tb_product_variants';
    protected $fillable = [
        'product_id',
        'size',
        'color',
        'stock'
    ];

    public function product() : BelongsTo{
        return $this->belongsTo(Product::class);
    }
}
