<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Name to show in the UI: the stored name run through the JSON
     * translations (lang/ar.json carries the seeded category names), so
     * names without a translation, e.g. ones a visitor typed, show as stored.
     */
    public function getDisplayNameAttribute(): string
    {
        $translated = __($this->name);

        return is_string($translated) && $translated !== '' ? $translated : (string) $this->name;
    }
}
