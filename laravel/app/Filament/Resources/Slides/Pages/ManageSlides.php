<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Conteudo\SlidesPadrao;
use App\Models\Slide;
use App\Filament\Resources\Slides\SlideResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageSlides extends ManageRecords
{
    protected static string $resource = SlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Novo slide')
                ->hidden(fn () => Slide::count() >= Slide::MAXIMO)
                ->tooltip('O carrossel aceita até '.Slide::MAXIMO.' slides.')
                ->modalWidth('2xl'),

            Action::make('verSite')
                ->label('Ver o site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('inicio'), shouldOpenInNewTab: true),

            Action::make('restaurarSlides')
                ->label('Restaurar slides originais')
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Todos os slides atuais e as imagens enviadas serão apagados, e o carrossel volta a ter os 3 slides originais.')
                ->action(function (): void {
                    SlidesPadrao::restaurar();

                    Notification::make()->title('Slides originais restaurados')->success()->send();
                }),
        ];
    }
}
