<?php

namespace App\Models;

use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['number', 'monthly_rate', 'is_available'])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true)
            ->whereDoesntHave('leases', fn (Builder $leases) => $leases->activeOn(today()->toDateString()));
    }

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }
}
