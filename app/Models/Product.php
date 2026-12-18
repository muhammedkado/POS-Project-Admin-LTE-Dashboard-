<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'image',
        'purchasing_price',
        'selling_price',
        'stock',
    ];

    protected $appends = ['image_path', 'profit_percent'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImagePathAttribute()
    {
        return asset('uploads/product_images/' . ($this->image ?: 'default.jpg'));
    }

    /** True when a real image was uploaded (not the shared default.jpg placeholder). */
    public function hasCustomImage(): bool
    {
        return $this->image && $this->image !== 'default.jpg';
    }

    /** Up to two initials, used as a small placeholder when there is no image. */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/u', trim((string) $this->name), -1, PREG_SPLIT_NO_EMPTY);

        return mb_strtoupper(implode('', array_map(
            fn ($word) => mb_substr($word, 0, 1),
            array_slice($words, 0, 2)
        )));
    }

    public function getProfitPercentAttribute()
    {
        if (! $this->purchasing_price || $this->purchasing_price == 0) {
            return 0;
        }

        return round((($this->selling_price - $this->purchasing_price) / $this->purchasing_price) * 100, 2);
    }
}
