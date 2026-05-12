<?php

namespace App\Filament\Resources\Subscriptions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use App\Filament\Resources\Subscriptions\SubscriptionResource;
class SubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')
                    ->sortable()
                    ->searchable( ),
                TextColumn::make('offer.name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('amount_paid')
                    ->numeric()
                    ->suffix(' EGP')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match($state) {
                        'active'  => 'success',
                        'expired' => 'danger',
                        'pending' => 'warning',
                        default   => 'gray',
                    }),

                TextColumn::make('payment_method')
                    ->badge()
                    ->color(fn(string $state): string => match($state) {
                        'cash' => 'info',
                        'card' => 'primary',
                        default => 'gray',
                    })
                    ->icon(fn( $state) => match($state) {
                        'cash' => 'heroicon-o-banknotes',
                        'card' => 'heroicon-o-credit-card',
                        default => 'heroicon-o-question-mark-circle',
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
                    ->label('Subscription status')
                    ->options([
                        'active'  => 'Active',
                        'expired' => 'Expired',
                        'pending' => 'Pending',
                    ])
                    ->placeholder('Select Subscription status'),

                SelectFilter::make('payment_method')
                    ->label('Payment method')
                    ->options([
                        'cash' => 'Cash',
                        'card' => 'Card',
                    ])->placeholder('Select payment method'),

            ])->filtersApplyAction(
                fn (Action $action) => $action
                    ->label('Apply Filters')
                    ->icon('heroicon-o-adjustments-horizontal'),
            ) ->filtersTriggerAction(
                fn (Action $action) => $action
                    ->button()
                    ->label('Filter')
                    ->icon('heroicon-o-adjustments-horizontal'),
            )
            // ->deferFilters(false)
            ->recordActions([
                ViewAction::make()
                ->icon('heroicon-m-eye')
                ->iconButton(),
                EditAction::make()
                ->icon('heroicon-m-pencil-square')
                ->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])->heading('Subscriptions')
            ->description('Manage your subscriptions here.')
            ->searchPlaceholder('Search subscriptions...')
            ->reorderableColumns()
            ->deferColumnManager(false)
            ->emptyStateHeading('No subscriptions found')
            ->emptyStateDescription('No subscriptions found')
            ->emptyStateIcon('heroicon-o-face-frown')
            ->emptyStateActions([
                Action::make('createSubscription')
                    ->label('Create Subscription')
                    ->icon('heroicon-o-plus-circle')
                    ->url(SubscriptionResource::getUrl('create'))
                    ->button(),
            ])

            ;
    }
}
