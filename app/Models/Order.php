<?php

namespace App\Models;

use AddressInfo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    //
    protected $table = 'tb_orders';
    protected $fillable = [
        'user_id',
        'recipient_name',
        'phone',
        'address_line',
        'city',
        'province',
        'postal_code',
        'subtotal',
        'delivery_fee',
        'total',
        'payment_method',
        'payment_status',
        'status',
    ];

    protected function casts() : array{
        return [
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function user() :BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function address() : BelongsTo{
        return $this->belongsTo(Address::class);
    }

    public function items() :HasMany{
        return $this->hasMany(OrderItem::class);
    }
}
