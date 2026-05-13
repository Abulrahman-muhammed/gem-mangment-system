<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class LatestSubscriptionsWidget extends TableWidget
{
    protected static ?string $heading = 'Latest Subscriptions';

    protected static ?string $description = 'Most recent subscriptions in the system.';

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public function getTableQuery(): Builder
    {
        return Subscription::query()
            ->latest('created_at');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns([
                TextColumn::make('member.name')
                    ->label('Member')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user'),

                TextColumn::make('offer.name')
                    ->label('Offer')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('start_date')
                    ->date()
                    ->sortable()
                    ->icon('heroicon-o-calendar'),

                TextColumn::make('end_date')
                    ->date()
                    ->sortable()
                    ->icon('heroicon-o-calendar'),

                TextColumn::make('amount_paid')
                    ->label('Amount Paid')
                    ->money('EGP')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->icon(fn (string $state): string => match ($state) {
                        'active'  => 'heroicon-o-check-circle',
                        'expired' => 'heroicon-o-x-circle',
                        'pending' => 'heroicon-o-clock',
                        default   => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active'  => 'success',
                        'expired' => 'danger',
                        'pending' => 'warning',
                        default   => 'gray',
                    }),

                TextColumn::make('payment_method')
                    ->label('Payment')
                    ->badge()
                    ->icon(fn (string $state): string => match ($state) {
                        'cash'  => 'heroicon-o-banknotes',
                        'card'  => 'heroicon-o-credit-card',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'cash'  => 'success',
                        'card'  => 'primary',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Subscription Status')
                    ->options([
                        'active'  => 'Active',
                        'expired' => 'Expired',
                        'pending' => 'Pending',
                    ])
                    ->placeholder('All Statuses'),

                SelectFilter::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'cash' => 'Cash',
                        'card' => 'Card',
                    ])
                    ->placeholder('All Payment Methods'),
            ])
            ->striped()
            ->paginated([5, 10, 25])
            ->searchPlaceholder('Search subscriptions...')
            ->reorderableColumns()
            ->deferColumnManager(false)
            ->emptyStateHeading('No subscriptions found')
            ->emptyStateDescription('There are no subscriptions available right now.')
            ->emptyStateIcon('heroicon-o-face-frown');
    }
}