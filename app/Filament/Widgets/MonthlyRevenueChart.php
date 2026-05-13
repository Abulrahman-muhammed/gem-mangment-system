<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use Filament\Widgets\ChartWidget;

class MonthlyRevenueChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Revenue';

    protected ?string $description = 'Total revenue per month for the current year';

    protected static ?int $sort = 3;

    protected string $color = 'success';

    protected function getData(): array
    {
        $months = [];
        $revenues = [];

        for ($month = 1; $month <= 12; $month++) {
            $months[] = date('M', mktime(0, 0, 0, $month, 1));

            $revenues[] = Subscription::query()
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', $month)
                ->sum('amount_paid');
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Revenue (EGP)',
                    'data'            => $revenues,
                    'fill'            => true,
                    'borderColor'     => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'pointBackgroundColor' => '#10b981',
                    'pointBorderColor'     => '#fff',
                    'pointRadius'          => 5,
                    'tension'              => 0.4,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => true],
                'tooltip' => ['enabled' => true],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => 'function(value) { return value + " EGP"; }',
                    ],
                ],
            ],
        ];
    }
}