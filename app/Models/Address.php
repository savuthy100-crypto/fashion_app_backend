<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    //
    protected $table = 'tb_addresses';
    protected $fillable = [
        'user_id',
        'recipient_name',
        'phone',
        'address_line',
        'city',
        'province',
        'postal_code',
        'is_default',
    ];

    protected function casts() : array{
        return [
            'is_defualt' => 'boolean',
        ];
    }

    public function user() : BelongsTo{
        return $this->belongsTo(User::class);
    }
}
