<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'transaction_code', 'type', 'package_id', 'item_id', 'quantity', 'total'])]
class Transaction extends Model
{
    use HasFactory;

    public const TYPE_INCOME = 'income';

    public const TYPE_EXPENSE = 'expense';

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'total' => 'integer',
        ];
    }

    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total, 0, ',', '.');
    }

    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('d-m-Y H:i:s');
    }

    public function getFormattedUpdatedAtAttribute(): string
    {
        return $this->updated_at->format('d-m-Y H:i:s');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id', 'id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}
