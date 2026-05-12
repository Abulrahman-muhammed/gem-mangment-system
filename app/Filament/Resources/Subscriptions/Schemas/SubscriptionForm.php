<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use App\Models\Offer;
use Carbon\Carbon;

class SubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Member & Offer')
                ->icon('heroicon-o-user-group')
                ->columns(2)
                ->schema([
                    Select::make('member_id')
                        ->label('Member')
                        ->relationship('member', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('offer_id')
                        ->label('Offer')
                        ->relationship('offer', 'name')
                        ->preload()
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(
                            fn($state, callable $set, callable $get) =>
                                self::updateDatesAndPrice($set, $get)
                        ),
                ]),

            Section::make('Subscription Period')
                ->icon('heroicon-o-calendar-days')
                ->columns(2)
                ->schema([
                    DatePicker::make('start_date')
                        ->required()
                        ->default(now()->format('Y-m-d'))
                        ->minDate(now()->format('Y-m-d'))  // prevent backdating
                        ->live()
                        ->afterStateUpdated(
                            fn($state, callable $set, callable $get) =>
                                self::updateDatesAndPrice($set, $get)
                        ),

                    DatePicker::make('end_date')
                        ->required()
                        ->disabled()                        // read-only
                        ->dehydrated()                      // still saves to DB when disabled
                        ->helperText('Auto-calculated from offer duration'),
                ]),

            Section::make('Payment Details')
                ->icon('heroicon-o-credit-card')
                ->columns(3)
                ->schema([
                    TextInput::make('amount_paid')
                        ->required()
                        ->numeric()
                        ->minValue(0)
                        ->prefix('EGP')
                        ->helperText('Auto-filled from offer price'),

                    Select::make('status')
                        ->options([
                            'active'  => 'Active',
                            'expired' => 'Expired',
                            'pending' => 'Pending',
                        ])
                        ->default('active')
                        ->required(),

                    Select::make('payment_method')
                        ->options([
                            'cash' => 'Cash',
                            'card' => 'Card',
                        ])
                        ->default('cash')
                        ->required(),
                ]),

            Section::make('Additional Notes')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Textarea::make('notes')
                        ->placeholder('Any additional details about this subscription...')
                        ->rows(3)
                        ->default(null)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    protected static function updateDatesAndPrice(callable $set, callable $get): void
    {
        $offerId   = $get('offer_id');
        $startDate = $get('start_date');

        if (! $offerId) {
            return;
        }

        $offer = Offer::find($offerId);

        if (! $offer) {
            return;
        }

        $set('amount_paid', $offer->price);

        if (filled($startDate)) {
            $set(
                'end_date',
                Carbon::parse($startDate)
                    ->addDays($offer->duration_days)
                    ->format('Y-m-d')
            );
        }
    }
}