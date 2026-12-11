<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;
use Ramsey\Uuid\Type\Decimal;

class Product extends Model
{
    //
    protected $table = 'tb_products';
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'is_active'
    ];

    #[Override]
    protected function casts() : array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean'
        ];
    }
    public function category () : BelongsTo{
        return $this->belongsTo(Category::class);

    }
    public function variants() : HasMany{
        return $this -> hasMany(ProductVariant::class);
    }

}
