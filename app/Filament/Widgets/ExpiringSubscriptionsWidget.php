<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Builder;

class ExpiringSubscriptionsWidget extends TableWidget
{
    protected static ?string $heading = 'Expiring Soon';

    protected static ?string $description = 'Active subscriptions expiring within the next 7 days.';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function getTableQuery(): Builder
    {
        return Subscription::query()
            ->where('status', 'active')
            ->whereBetween('end_date', [
                now()->startOfDay(),
                now()->addDays(7)->endOfDay(),
            ])
            ->orderBy('end_date');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())

            ->columns([

                TextColumn::make('member.name')
                    ->label('Member')
                    ->weight(FontWeight::Bold)
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),

                TextColumn::make('member.phone')
                    ->label('Phone')
                    ->icon('heroicon-o-phone')
                    ->copyable()
                    ->copyMessage('Phone number copied!')
                    ->copyMessageDuration(1500),

                TextColumn::make('offer.name')
                    ->label('Offer')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Expires On')
                    ->date()
                    ->sortable()
                    ->color('danger')
                    ->icon('heroicon-o-calendar'),

                TextColumn::make('days_left')
                    ->label('Days Left')
                    ->getStateUsing(fn ($record) =>
                    now()->startOfDay()->diffInDays($record->end_date->startOfDay()
                    )   
                    )

                    ->badge()

                    ->icon(fn ($state) => match (true) {
                        $state <= 1 => 'heroicon-o-exclamation-triangle',
                        $state <= 3 => 'heroicon-o-clock',
                        default     => 'heroicon-o-check-circle',
                    })

                    ->color(fn ($state): string => match (true) {
                        $state <= 1 => 'danger',
                        $state <= 3 => 'warning',
                        default     => 'info',
                    })

                    ->formatStateUsing(function ($state) {

                        return match (true) {
                            $state === 0 => 'Today',
                            $state === 1 => 'Tomorrow',
                            default => "{$state} days left",
                        };
                    }),

                TextColumn::make('amount_paid')
                    ->label('Amount Paid')
                    ->money('EGP')
                    ->sortable(),
            ])

            ->striped()

            ->paginated([5, 10])

            ->searchPlaceholder('Search expiring subscriptions...')

            ->emptyStateHeading('No expiring subscriptions')

            ->emptyStateDescription(
                'No active subscriptions expiring in the next 7 days.'
            )

            ->emptyStateIcon('heroicon-o-check-badge');
    }
}