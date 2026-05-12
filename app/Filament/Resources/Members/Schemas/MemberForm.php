<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Personal Information')
                ->icon('heroicon-o-user')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Full Name')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('e.g. Ahmed Hassan'),

                    Select::make('gender')
                        ->label('Gender')
                        ->options([
                            'male'   => 'Male',
                            'female' => 'Female',
                        ]),

                    DatePicker::make('birthdate')
                        ->label('Date of Birth')
                        ->maxDate(now()->subYears(5)->format('Y-m-d')) 
                        ->displayFormat('d/m/Y'),
                ]),

            Section::make('Contact Details')
                ->icon('heroicon-o-phone')
                ->columns(2)
                ->schema([
                    TextInput::make('phone')
                        ->label('Phone Number')
                        ->required()
                        ->tel()
                        ->unique(ignoreRecord: true)
                        ->maxLength(20)
                        ->placeholder('+20 1XX XXX XXXX'),

                    TextInput::make('email')
                        ->label('Email Address')
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->maxLength(150)
                        ->placeholder('member@example.com'),
                ]),

            Section::make('Additional Notes')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Textarea::make('notes')
                        ->label('Notes')
                        ->placeholder('Any relevant information about this member...')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

        ]);
    }
}