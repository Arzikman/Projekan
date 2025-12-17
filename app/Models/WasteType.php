<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'unit',
        'price_per_unit',
    ];
    public function donationItems(): HasMany
    {
        return $this->hasMany(DonationItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
