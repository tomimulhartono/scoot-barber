<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'stock'])]
class Item extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['stock' => 'integer'];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'item_id', 'id');
    }
}
