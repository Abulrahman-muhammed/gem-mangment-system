<?php

namespace App\Filament\Resources\Offers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\Offer;

class OfferInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Offer Details')
                ->icon('heroicon-o-tag')
                ->columns(2)
                ->schema([
                    TextEntry::make('name')
                        ->label('Offer Name')
                        ->icon('heroicon-o-tag')
                        ->columnSpanFull(),

                    TextEntry::make('price')
                        ->label('Price')
                        ->prefix('EGP ')
                        ->numeric(decimalPlaces: 2)
                        ->icon('heroicon-o-banknotes'),

                    TextEntry::make('duration_days')
                        ->label('Duration')
                        ->suffix(' days')
                        ->icon('heroicon-o-clock'),

                    TextEntry::make('subscriptions_count')
                        ->label('Members Count')
                        ->icon('heroicon-o-user')
                        ->badge()
                        ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray'),
                ]),

            Section::make('Description')
                ->icon('heroicon-o-document-text')
                ->collapsible()
                ->collapsed()
                ->schema([
                    TextEntry::make('description')
                        ->label('Description')
                        ->placeholder('No description provided.')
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
                        ->since()
                        ->icon('heroicon-o-plus-circle'),

                    TextEntry::make('updated_at')
                        ->label('Last Updated')
                        ->since()
                        ->icon('heroicon-o-pencil-square'),
                ]),

        ]);
    }
}