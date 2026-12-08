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
        'address_id',
        'order_number',
        'recipient_name',
        'phone',
        'shipping_address',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'note'
    ];

    protected function casts() : array{
        return [
            'total_amount' => 'decimal:2',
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
