<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Filament\Resources\Subscriptions\SubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Subscription;
class ListSubscriptions extends ListRecords
{
    protected static string $resource = SubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

        public function getTabs(): array
    {
        return [
            'all' => Tab::make(),
            'active' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'active'))
                                                        ->badge(Subscription::where('status', 'active')->count())->icon('heroicon-o-check-circle'),
            'expired' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'expired'))->badge(Subscription::where('status', 'expired')->count())->icon('heroicon-o-clock'),
            'pending' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending'))->badge(Subscription::where('status', 'pending')->count())->icon('heroicon-o-question-mark-circle'),
        ];
    }

}
