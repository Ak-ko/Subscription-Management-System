<?php

namespace App\Support;

use App\Enums\SubscribeConcurrency;
use App\Models\Subscription;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class SubscriptionRenewal
{
    /**
     * @return array{
     *     subscriptionUserId: int,
     *     platform_id: int,
     *     subscribed_at: string,
     *     paid_at: string,
     *     paid_amount: string,
     *     subscribe_concurrency: string,
     * }
     */
    public static function suggestedFrom(Subscription $subscription): array
    {
        $cycle = $subscription->subscribe_concurrency;
        $anchor = $subscription->next_subscribed_at ?? $subscription->subscribed_at;
        $nextSubscribedAt = self::nextOccurrence($anchor, $cycle);

        return [
            'subscriptionUserId' => $subscription->user_id,
            'platform_id' => $subscription->platform_id,
            'subscribed_at' => $nextSubscribedAt->format('Y-m-d\TH:i'),
            'paid_at' => now()->format('Y-m-d\TH:i'),
            'paid_amount' => (string) $subscription->paid_amount,
            'subscribe_concurrency' => $cycle->value,
        ];
    }

    public static function canRenew(Subscription $subscription): bool
    {
        return $subscription->subscribe_concurrency !== SubscribeConcurrency::Onetime;
    }

    public static function nextOccurrence(CarbonInterface $from, SubscribeConcurrency $cycle): Carbon
    {
        $date = Carbon::instance($from);

        return match ($cycle) {
            SubscribeConcurrency::Monthly => $date->copy()->addMonth(),
            SubscribeConcurrency::Yearly => $date->copy()->addYear(),
            SubscribeConcurrency::Onetime => $date,
        };
    }

    public static function nextBillingDate(CarbonInterface $subscribedAt, SubscribeConcurrency $cycle): ?Carbon
    {
        return match ($cycle) {
            SubscribeConcurrency::Monthly, SubscribeConcurrency::Yearly => self::nextOccurrence($subscribedAt, $cycle),
            SubscribeConcurrency::Onetime => null,
        };
    }
}
