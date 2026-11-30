<?php

namespace App\Filament\Resources\Textos;

use App\Conteudo\TextosPadrao;
use App\Filament\Resources\Textos\Pages\ManageTextos;
use App\Models\Texto;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Textos do site no painel.
 *
 * O cliente só edita o conteúdo. Quais textos existem é definido no código
 * (App\Conteudo\TextosPadrao), porque cada um tem um lugar fixo na página.
 */
class TextoResource extends Resource
{
    protected static ?string $model = Texto::class;

    protected static ?string $slug = 'textos';

    protected static ?string $modelLabel = 'texto';

    protected static ?string $pluralModelLabel = 'textos do site';

    protected static ?string $navigationLabel = 'Textos do site';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'rotulo';

    /** Limites de tamanho por tipo, para o texto não quebrar o layout. */
    public const LIMITES = [
        'linha' => 150,
        'paragrafo' => 600,
        'lista' => 1000,
    ];

    public static function form(Schema $schema): Schema
    {
        $tipo = fn (?Texto $record): string => $record?->tipo ?? 'linha';

        return $schema
            ->components([
                // Uma linha: campo simples.
                TextInput::make('valor')
                    ->label(fn (?Texto $record) => $record?->rotulo)
                    ->visible(fn (?Texto $record) => $tipo($record) === 'linha')
                    ->required()
                    ->maxLength(self::LIMITES['linha']),

                // Parágrafo ou lista: caixa de texto maior.
                Textarea::make('valor')
                    ->label(fn (?Texto $record) => $record?->rotulo)
                    ->visible(fn (?Texto $record) => $tipo($record) !== 'linha')
                    ->required()
                    ->autosize()
                    ->rows(4)
                    ->maxLength(fn (?Texto $record) => self::LIMITES[$tipo($record)])
                    ->helperText(fn (?Texto $record) => $tipo($record) === 'lista'
                        ? 'Escreva um item por linha.'
                        : null),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('ordem')
            ->paginated(false)
            ->defaultGroup(
                Group::make('secao')
                    ->label('Seção')
                    ->titlePrefixedWithLabel(false)
                    ->collapsible()
                    // Seções na ordem em que aparecem na página, não em ordem alfabética.
                    ->orderQueryUsing(fn (Builder $query) => $query->orderBy('ordem')),
            )
            ->groupingSettingsHidden()
            ->columns([
                TextColumn::make('rotulo')
                    ->label('Campo')
                    ->searchable()
                    ->width('30%'),
                TextColumn::make('valor')
                    ->label('Texto')
                    ->searchable()
                    ->wrap()
                    ->limit(160),
                TextColumn::make('updated_at')
                    ->label('Alterado em')
                    ->since()
                    ->dateTimeTooltip('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('pagina')
                    ->label('Página')
                    ->options(TextosPadrao::NOMES_PAGINAS),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading(fn (Texto $record) => "{$record->secao}: {$record->rotulo}")
                    ->modalWidth('xl'),

                Action::make('restaurarOriginal')
                    ->label('Restaurar original')
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->color('gray')
                    ->visible(fn (Texto $record) => $record->valorOriginal() !== null
                        && $record->valor !== $record->valorOriginal())
                    ->requiresConfirmation()
                    ->modalDescription(fn (Texto $record) => "O texto volta a ser: \"{$record->valorOriginal()}\"")
                    ->action(function (Texto $record): void {
                        $record->update(['valor' => $record->valorOriginal()]);

                        Notification::make()->title('Texto original restaurado')->success()->send();
                    }),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTextos::route('/'),
        ];
    }
}
