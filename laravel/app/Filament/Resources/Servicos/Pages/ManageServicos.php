<?php

namespace App\Filament\Resources\Servicos\Pages;

use App\Conteudo\ServicosPadrao;
use App\Filament\Resources\Servicos\ServicoResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageServicos extends ManageRecords
{
    protected static string $resource = ServicoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Novo serviço')
                ->modalWidth('3xl'),

            Action::make('verSite')
                ->label('Ver a página')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('servicos'), shouldOpenInNewTab: true),

            Action::make('restaurarServicos')
                ->label('Restaurar serviços originais')
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Todos os serviços atuais serão apagados e a lista volta a ter os 6 serviços originais.')
                ->action(function (): void {
                    ServicosPadrao::restaurar();

                    Notification::make()->title('Serviços originais restaurados')->success()->send();
                }),
        ];
    }
}
