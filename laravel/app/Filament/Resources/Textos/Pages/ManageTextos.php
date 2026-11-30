<?php

namespace App\Filament\Resources\Textos\Pages;

use App\Filament\Resources\Textos\TextoResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageTextos extends ManageRecords
{
    protected static string $resource = TextoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verSite')
                ->label('Ver o site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('inicio'), shouldOpenInNewTab: true),
        ];
    }
}
