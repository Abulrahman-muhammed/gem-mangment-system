<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Member;
class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
    public function getTabs(): array
    {
        return [
            'all' => Tab::make()->badge(Member::count())->icon('heroicon-o-users'),
            'male' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('gender', 'male'))
                ->badge(Member::where('gender', 'male')->count())->icon('heroicon-o-user'),
            'female' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('gender', 'female'))
                ->badge(Member::where('gender', 'female')->count())->icon('heroicon-o-user'),
        ];
    }
}
