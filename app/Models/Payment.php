<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['bill_id', 'information', 'proof_path', 'confirmed_at', 'review_note'])]
class Payment extends Model
{
    use HasFactory;

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    protected function casts(): array
    {
        return ['confirmed_at' => 'datetime'];
    }
}
