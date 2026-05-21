<?php

namespace App\Models;

use App\Enums\SubscribeConcurrency;
use App\Support\SubscriptionRenewal;
use Database\Factories\SubscriptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'platform_id',
    'paid_amount',
    'currency',
    'subscribed_at',
    'paid_at',
    'next_subscribed_at',
    'attachment',
    'subscribe_concurrency',
])]
class Subscription extends Model
{
    /** @use HasFactory<SubscriptionFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'currency' => 'MYR',
    ];

    protected function casts(): array
    {
        return [
            'paid_amount' => 'decimal:2',
            'subscribed_at' => 'datetime',
            'paid_at' => 'datetime',
            'next_subscribed_at' => 'datetime',
            'subscribe_concurrency' => SubscribeConcurrency::class,
        ];
    }

    protected function attachmentUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->attachment
            ? Storage::disk('public')->url($this->attachment)
            : null);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class)->withTrashed();
    }

    public function attachmentIsPdf(): bool
    {
        return $this->attachment !== null
            && Str::of($this->attachment)->lower()->endsWith('.pdf');
    }

    public function attachmentIsImage(): bool
    {
        return $this->attachment !== null && ! $this->attachmentIsPdf();
    }

    public function canRenew(): bool
    {
        return SubscriptionRenewal::canRenew($this);
    }
}
