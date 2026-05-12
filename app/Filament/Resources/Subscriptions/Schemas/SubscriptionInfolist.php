<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubscriptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Member & Offer')
                ->icon('heroicon-o-user-group')
                ->columns(2)
                ->schema([
                    TextEntry::make('member.name')
                        ->label('Member')
                        ->icon('heroicon-o-user'),

                    TextEntry::make('offer.name')
                        ->label('Offer')
                        ->icon('heroicon-o-tag'),
                ]),

            Section::make('Subscription Period')
                ->icon('heroicon-o-calendar-days')
                ->columns(2)
                ->schema([
                    TextEntry::make('start_date')
                        ->label('Start Date')
                        ->date('d M Y')
                        ->icon('heroicon-o-calendar'),

                    TextEntry::make('end_date')
                        ->label('End Date')
                        ->date('d M Y')
                        ->icon('heroicon-o-calendar'),
                ]),

            Section::make('Payment Details')
                ->icon('heroicon-o-credit-card')
                ->columns(3)
                ->schema([
                    TextEntry::make('amount_paid')
                        ->label('Amount Paid')
                        ->prefix('EGP ')
                        ->numeric(decimalPlaces: 2),

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->color(fn(string $state): string => match($state) {
                            'active'  => 'success',
                            'expired' => 'danger',
                            'pending' => 'warning',
                            default   => 'gray',
                        }),

                    TextEntry::make('payment_method')
                        ->label('Payment Method')
                        ->badge()
                        ->color(fn(string $state): string => match($state) {
                            'cash' => 'info',
                            'card' => 'primary',
                            default => 'gray',
                        })
                        ->formatStateUsing(fn(string $state): string => ucfirst($state)),
                ]),

            Section::make('Additional Notes')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->collapsible()
                ->collapsed()
                ->schema([
                    TextEntry::make('notes')
                        ->label('Notes')
                        ->placeholder('No notes recorded.')
                        ->columnSpanFull(),
                ]),

            Section::make('Record Info')
                ->icon('heroicon-o-clock')
                ->columns(2)
                ->collapsible()
                ->collapsed()
                ->schema([
                    TextEntry::make('created_at')
                        ->label('Created')
                        ->dateTime('d M Y, H:i')
                        ->icon('heroicon-o-plus-circle'),

                    TextEntry::make('updated_at')
                        ->label('Last Updated')
                        ->dateTime('d M Y, H:i')
                        ->icon('heroicon-o-pencil-square'),
                ]),

        ]);
    }
}