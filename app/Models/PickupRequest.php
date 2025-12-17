<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupRequest extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk mass assignment
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'address',
        'status',
        'scheduled_at',
    ];

    /**
     * Casting kolom tertentu
     *
     * @var array<string, string>
     */
    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    /**
     * Relasi: PickupRequest dimiliki oleh seorang User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
