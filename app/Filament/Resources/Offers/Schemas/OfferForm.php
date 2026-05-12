<?php

namespace App\Filament\Resources\Offers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Offer Details')
                ->icon('heroicon-o-tag')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('e.g. Monthly Premium')
                        ->columnSpanFull(),

                    TextInput::make('price')
                        ->required()
                        ->numeric()
                        ->minValue(0)
                        ->prefix('EGP')
                        ->helperText('Price members will be charged'),

                    TextInput::make('duration_days')
                        ->label('Duration (days)')
                        ->required()
                        ->numeric()
                        ->minValue(1)
                        ->suffix('days')
                        ->helperText('How long the subscription lasts'),
                ]),

            Section::make('Description')
                ->icon('heroicon-o-document-text')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Textarea::make('description')
                        ->placeholder('Describe what this offer includes...')
                        ->rows(3)
                        ->default(null)
                        ->columnSpanFull(),
                ]),

        ]);
    }
}