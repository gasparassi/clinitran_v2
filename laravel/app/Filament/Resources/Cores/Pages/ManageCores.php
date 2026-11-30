<?php

namespace App\Filament\Resources\Cores\Pages;

use App\Filament\Resources\Cores\CorResource;
use App\Models\Cor;
use Database\Seeders\CorSeeder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageCores extends ManageRecords
{
    protected static string $resource = CorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verSite')
                ->label('Ver o site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('inicio'), shouldOpenInNewTab: true),

            Action::make('restaurarPaleta')
                ->label('Restaurar cores originais')
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Todas as cores voltam para a paleta original da Clinitran.')
                ->action(function (): void {
                    static::restaurarPaletaOriginal();

                    Notification::make()
                        ->title('Cores originais restauradas')
                        ->success()
                        ->send();
                }),
        ];
    }

    /**
     * Volta cada cor ao valor original. Usa update() no model para que o
     * cache do /css/tema.css seja limpo (ver Cor::booted).
     */
    public static function restaurarPaletaOriginal(): void
    {
        foreach (CorSeeder::PALETA as $ordem => $original) {
            Cor::updateOrCreate(
                ['chave' => $original['chave']],
                ['rotulo' => $original['rotulo'], 'valor' => $original['valor'], 'ordem' => $ordem],
            );
        }
    }
}
