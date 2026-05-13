<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use Filament\Widgets\ChartWidget;
use Filament\Support\Colors\Color;
class SubscriptionStatusChart extends ChartWidget
{
    protected ?string $heading = 'Subscription Status';

    protected ?string $description = 'Distribution of subscription statuses';

    protected static ?int $sort = 4;

    protected string $color = 'info';

    protected function getData(): array
    {
        $active  = Subscription::where('status', 'active')->count();
        $expired = Subscription::where('status', 'expired')->count();
        $pending = Subscription::where('status', 'pending')->count();

        return [
            'datasets' => [
                [
                    'label'           => 'Subscriptions',
                    'data'            => [$active, $expired, $pending],
                    'backgroundColor' => ['#10b981', '#ef4444', '#f59e0b'],
                    'borderColor'     => ['#059669', '#dc2626', '#d97706'],
                    'borderWidth'     => 2,
                    'hoverOffset'     => 6,
                ],
            ],
            'labels' => ['Active', 'Expired', 'Pending'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display'  => true,
                    'position' => 'bottom',
                ],
                'tooltip' => ['enabled' => true],
            ],
            'cutout' => '65%',
        ];
    }
}