<?php

namespace App\Filament\Resources\Duvidas\Pages;

use App\Conteudo\DuvidasPadrao;
use App\Filament\Resources\Duvidas\DuvidaResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageDuvidas extends ManageRecords
{
    protected static string $resource = DuvidaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nova pergunta')
                ->modalWidth('2xl'),

            Action::make('verSite')
                ->label('Ver a página')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('duvidas'), shouldOpenInNewTab: true),

            Action::make('restaurarDuvidas')
                ->label('Restaurar perguntas originais')
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Todas as perguntas atuais serão apagadas e a lista volta a ter as 6 perguntas originais.')
                ->action(function (): void {
                    DuvidasPadrao::restaurar();

                    Notification::make()->title('Perguntas originais restauradas')->success()->send();
                }),
        ];
    }
}
