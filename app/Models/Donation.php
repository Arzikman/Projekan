<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk mass assignment
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'pickup_date',
    ];

    /**
     * Relasi: Donation dimiliki oleh seorang User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Donation memiliki banyak DonationItem
     */
    public function donationItems(): HasMany
    {
        return $this->hasMany(DonationItem::class);
    }
}
