<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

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
        'is_active',
    ];

    protected $appends = [
        'image_url',
    ];

    #[Override]
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        $baseUrl = app()->bound('request')
            ? request()->getSchemeAndHttpHost()
            : rtrim((string) config('app.url'), '/');

        return rtrim($baseUrl, '/').'/storage/'.ltrim($this->image, '/');
    }

    public function priceInCents(): int
    {
        [$whole, $fraction] = array_pad(
            explode('.', (string) $this->price, 2),
            2,
            '0'
        );

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);

    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
