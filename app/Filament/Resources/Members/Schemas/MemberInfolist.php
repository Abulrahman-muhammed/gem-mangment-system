<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Personal Information')
                ->icon('heroicon-o-user')
                ->columns(2)
                ->schema([
                    TextEntry::make('name')
                        ->label('Full Name')
                        ->icon('heroicon-o-user'),

                    TextEntry::make('gender')
                        ->label('Gender')
                        ->badge()
                        ->color(fn(?string $state): string => match($state) {
                            'male'   => 'info',
                            'female' => 'pink',
                            default  => 'gray',
                        })
                        ->placeholder('—'),

                    TextEntry::make('birthdate')
                        ->label('Date of Birth')
                        ->date('d M Y')
                        ->icon('heroicon-o-cake')
                        ->placeholder('—'),
                ]),

            Section::make('Contact Details')
                ->icon('heroicon-o-phone')
                ->columns(2)
                ->schema([
                    TextEntry::make('phone')
                        ->label('Phone Number')
                        ->icon('heroicon-o-phone')
                        ->copyable()
                        ->copyMessage('Phone number copied'),

                    TextEntry::make('email')
                        ->label('Email Address')
                        ->icon('heroicon-o-envelope')
                        ->copyable()
                        ->copyMessage('Email address copied')
                        ->placeholder('—'),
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
Section::make('Membership Status')
    ->icon('heroicon-o-identification')
    ->columns(2)
    ->schema([
        TextEntry::make('activeSubscription.offer.name')  // ← camelCase matches the method name
            ->label('Current Plan')
            ->icon('heroicon-o-tag')
            ->placeholder('No active subscription'),

        TextEntry::make('activeSubscription.status')
            ->label('Status')
            ->badge()
            ->color(fn(?string $state): string => match($state) {
                'active'  => 'success',
                'expired' => 'danger',
                'pending' => 'warning',
                default   => 'gray',
            })
            ->placeholder('—'),

        TextEntry::make('activeSubscription.start_date')
            ->label('Started')
            ->date('d M Y')
            ->icon('heroicon-o-play')
            ->placeholder('—'),

        TextEntry::make('activeSubscription.end_date')
            ->label('Expires')
            ->date('d M Y')
            ->icon('heroicon-o-calendar')
            ->color(fn($record): string => match(true) {
                $record->activeSubscription === null                                    => 'gray',
                $record->activeSubscription->end_date->isPast()                        => 'danger',
                $record->activeSubscription->end_date->diffInDays(now()) <= 7          => 'warning',
                default                                                                => 'success',
            })
            ->placeholder('—'),
    ]),
        ]);
    }
}