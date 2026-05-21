<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriptionExporter
{
    /**
     * @param  Collection<int, Subscription>  $subscriptions
     */
    public function download(Collection $subscriptions, string $filename = 'subscriptions.xlsx'): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->fromArray([
            __('User'),
            __('Platform'),
            __('Subscribed at'),
            __('Paid amount (:symbol)', ['symbol' => config('currency.symbol')]),
            __('Currency'),
            __('Paid at'),
            __('Attachment'),
        ]);

        $row = 2;

        foreach ($subscriptions as $subscription) {
            $sheet->fromArray([
                $subscription->user->name,
                $subscription->platform->name,
                $subscription->subscribed_at->format('Y-m-d H:i'),
                $subscription->paid_amount,
                $subscription->currency,
                $subscription->paid_at?->format('Y-m-d H:i') ?? '',
                $subscription->attachment_url ?? '',
            ], null, 'A'.$row);
            $row++;
        }

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
