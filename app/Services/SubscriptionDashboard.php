<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SubscriptionDashboard
{
    /**
     * @return array{
     *     total_amount: float,
     *     total_subscriptions: int,
     *     subscribing_users: int,
     *     platform_spending: array<int, array{label: string, value: float, percentage: float}>,
     *     daily_trend: array<int, array{label: string, count: int, amount: float, percentage: float}>
     * }
     */
    public function build(Builder $query, string $dateFrom, string $dateTo): array
    {
        $statsQuery = clone $query;

        $totalAmount = (float) (clone $statsQuery)->sum('paid_amount');
        $totalSubscriptions = (clone $statsQuery)->count();
        $subscribingUsers = (int) (clone $statsQuery)->distinct('user_id')->count('user_id');

        $platformSpending = $this->platformSpending($query, $totalAmount);
        $dailyTrend = $this->dailyTrend($query, $dateFrom, $dateTo);

        return [
            'total_amount' => $totalAmount,
            'total_subscriptions' => $totalSubscriptions,
            'subscribing_users' => $subscribingUsers,
            'platform_spending' => $platformSpending,
            'daily_trend' => $dailyTrend,
        ];
    }

    /**
     * @return array<int, array{label: string, value: float, percentage: float}>
     */
    private function platformSpending(Builder $query, float $totalAmount): array
    {
        $rows = (clone $query)
            ->join('platforms', 'subscriptions.platform_id', '=', 'platforms.id')
            ->select('platforms.name as label', DB::raw('SUM(subscriptions.paid_amount) as value'))
            ->groupBy('platforms.id', 'platforms.name')
            ->orderByDesc('value')
            ->limit(8)
            ->get();

        return $rows->map(function ($row) use ($totalAmount) {
            $value = (float) $row->value;

            return [
                'label' => $row->label,
                'value' => $value,
                'percentage' => $totalAmount > 0 ? round(($value / $totalAmount) * 100, 1) : 0,
            ];
        })->all();
    }

    /**
     * @return array<int, array{label: string, count: int, amount: float, percentage: float}>
     */
    private function dailyTrend(Builder $query, string $dateFrom, string $dateTo): array
    {
        $start = Carbon::parse($dateFrom)->startOfDay();
        $end = Carbon::parse($dateTo)->endOfDay();

        $rows = (clone $query)
            ->select(
                DB::raw('DATE(subscribed_at) as day'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(paid_amount) as amount'),
            )
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $maxCount = max(1, (int) $rows->max('count'));

        $trend = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $day = $date->format('Y-m-d');
            $row = $rows->get($day);
            $count = (int) ($row->count ?? 0);

            $trend[] = [
                'label' => $date->format('M j'),
                'count' => $count,
                'amount' => (float) ($row->amount ?? 0),
                'percentage' => round(($count / $maxCount) * 100, 1),
            ];
        }

        return $trend;
    }
}
