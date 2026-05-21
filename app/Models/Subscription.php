<?php

namespace App\Models;

use App\Enums\SubscribeConcurrency;
use Database\Factories\SubscriptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'platform_id',
    'paid_amount',
    'currency',
    'subscribed_at',
    'next_subscribed_at',
    'attachment',
    'subscribe_concurrency',
])]
class Subscription extends Model
{
    /** @use HasFactory<SubscriptionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'paid_amount' => 'decimal:2',
            'subscribed_at' => 'datetime',
            'next_subscribed_at' => 'datetime',
            'subscribe_concurrency' => SubscribeConcurrency::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
