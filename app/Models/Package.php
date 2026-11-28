<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'price'])]
class Package extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['price' => 'integer'];
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', '.');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'package_id', 'id');
    }
}
