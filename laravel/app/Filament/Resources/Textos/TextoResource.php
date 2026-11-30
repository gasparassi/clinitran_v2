<?php

namespace App\Filament\Resources\Textos;

use App\Conteudo\Markdown;
use App\Conteudo\TextosPadrao;
use App\Filament\Resources\Textos\Pages\ManageTextos;
use App\Models\Texto;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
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
        'markdown' => 5000,
        'numero' => 9999,     // valor máximo
        'imagem' => 2048,     // KB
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

                // Texto formatado: editor de Markdown com os botões úteis aqui.
                MarkdownEditor::make('valor')
                    ->label(fn (?Texto $record) => $record?->rotulo)
                    ->visible(fn (?Texto $record) => $tipo($record) === 'markdown')
                    ->required()
                    ->maxLength(self::LIMITES['markdown'])
                    ->toolbarButtons([
                        ['bold', 'italic', 'link'],
                        ['heading', 'bulletList', 'orderedList'],
                        ['undo', 'redo'],
                    ])
                    ->helperText('Use ### para títulos. Escreva '.implode(', ', Markdown::MARCADORES).' para inserir os dados de contato atuais.'),

                // Número (contadores animados).
                TextInput::make('valor')
                    ->label(fn (?Texto $record) => $record?->rotulo)
                    ->visible(fn (?Texto $record) => $tipo($record) === 'numero')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(self::LIMITES['numero']),

                // Imagem: envia para public/uploads/paginas, recortada em 4:3.
                FileUpload::make('valor')
                    ->label(fn (?Texto $record) => $record?->rotulo)
                    ->visible(fn (?Texto $record) => $tipo($record) === 'imagem')
                    ->required()
                    ->image()
                    ->disk(Texto::DISCO_IMAGENS)
                    ->directory(Texto::DIRETORIO_IMAGENS)
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(self::LIMITES['imagem'])
                    ->imageCropAspectRatio('4:3')
                    ->imageResizeTargetWidth('1200')
                    ->imageResizeTargetHeight('900')
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions(['4:3'])
                    ->helperText('JPG, PNG ou WebP de até 2 MB, recortada no formato 4:3. "Restaurar original" volta à ilustração do site.'),

                // Parágrafo ou lista: caixa de texto maior.
                Textarea::make('valor')
                    ->label(fn (?Texto $record) => $record?->rotulo)
                    ->visible(fn (?Texto $record) => in_array($tipo($record), ['paragrafo', 'lista'], true))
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
                    // "Página inicial › Topo da página"
                    ->getKeyFromRecordUsing(fn (Texto $record) => "{$record->pagina}|{$record->secao}")
                    ->getTitleFromRecordUsing(fn (Texto $record) => (TextosPadrao::NOMES_PAGINAS[$record->pagina] ?? $record->pagina)." › {$record->secao}")
                    // Páginas na ordem de NOMES_PAGINAS e seções na ordem em que
                    // aparecem na página (não em ordem alfabética).
                    ->orderQueryUsing(fn (Builder $query) => self::ordenarPorPagina($query)->orderBy('ordem')),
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

    /** ORDER BY CASE pagina WHEN 'inicio' THEN 0 WHEN 'global' THEN 1 ... END */
    private static function ordenarPorPagina(Builder $query): Builder
    {
        $paginas = array_keys(TextosPadrao::NOMES_PAGINAS);
        $casos = implode(' ', array_fill(0, count($paginas), 'WHEN ? THEN ?'));
        $valores = [];
        foreach ($paginas as $posicao => $pagina) {
            array_push($valores, $pagina, $posicao);
        }

        return $query->orderByRaw("CASE pagina {$casos} ELSE 999 END", $valores);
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
