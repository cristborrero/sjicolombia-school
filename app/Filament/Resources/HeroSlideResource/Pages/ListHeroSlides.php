<?php

namespace App\Filament\Resources\HeroSlideResource\Pages;

use App\Filament\Resources\HeroSlideResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHeroSlides extends ListRecords
{
    protected static string $resource = HeroSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('global_settings')
                ->label('Ajustes del Hero')
                ->icon('heroicon-o-adjustments-horizontal')
                ->color('gray')
                ->url(\App\Filament\Pages\ManageHeroSettings::getUrl()),
            Actions\CreateAction::make(),
        ];
    }
}
