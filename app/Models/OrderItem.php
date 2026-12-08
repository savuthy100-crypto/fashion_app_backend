<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    //
    protected $table = 'tb_order_items';
    protected $fillable = [ 
        'order_id',
        'product_variant_id',
        'product_name',
        'size',
        'color',
        'unit_price',
        'quantity',
        'subtotal'
    ];

    protected function casts() :array{
        return [
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2'
        ];
    }   

    protected function order() : BelongsTo{
        return $this->belongsTo(Order::class);
    }

    protected function variant() :BelongsTo{
        return $this->belongsTo(ProductVariant::class,
        'product_variant_id'
        );
    }
 }
