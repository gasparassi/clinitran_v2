<?php

namespace App\Filament\Resources\Servicos;

use App\Filament\Resources\Servicos\Pages\ManageServicos;
use App\Http\Controllers\ContatoPaginaController;
use App\Models\Servico;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Serviços da clínica no painel: cards da página de serviços e destaques
 * da página inicial.
 */
class ServicoResource extends Resource
{
    protected static ?string $model = Servico::class;

    protected static ?string $slug = 'servicos';

    protected static ?string $modelLabel = 'serviço';

    protected static ?string $pluralModelLabel = 'serviços';

    protected static ?string $navigationLabel = 'Serviços';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'titulo';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->label('Nome do serviço')
                    ->required()
                    ->maxLength(80),

                Grid::make(3)->schema([
                    Select::make('categoria')
                        ->label('Categoria (filtro)')
                        ->options(Servico::CATEGORIAS)
                        ->required()
                        ->in(array_keys(Servico::CATEGORIAS)),
                    Select::make('icone')
                        ->label('Ícone')
                        ->options(Servico::ICONES)
                        ->required()
                        ->in(array_keys(Servico::ICONES)),
                    Select::make('assunto')
                        ->label('Assunto no formulário')
                        ->options(ContatoPaginaController::ASSUNTOS)
                        ->required()
                        ->in(array_keys(ContatoPaginaController::ASSUNTOS))
                        ->helperText('Já vem escolhido quando o visitante clica em "Quero agendar".'),
                ]),

                Textarea::make('resumo')
                    ->label('Resumo (aparece no card)')
                    ->required()
                    ->maxLength(160)
                    ->rows(2),

                Textarea::make('descricao')
                    ->label('Descrição (aparece ao clicar em "Saiba mais")')
                    ->required()
                    ->maxLength(600)
                    ->rows(4),

                Repeater::make('itens')
                    ->label('O que inclui')
                    ->simple(
                        TextInput::make('item')
                            ->required()
                            ->maxLength(120),
                    )
                    ->minItems(1)
                    ->maxItems(8)
                    ->reorderable()
                    ->addActionLabel('Adicionar item')
                    ->defaultItems(1),

                TextInput::make('publico')
                    ->label('Para quem')
                    ->required()
                    ->maxLength(120)
                    ->placeholder('ex.: todos os motoristas, de A a E'),

                Grid::make(2)->schema([
                    Toggle::make('destaque')
                        ->label('Destaque na página inicial'),
                    Toggle::make('ativo')
                        ->label('Mostrar no site')
                        ->default(true),
                ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('ordem')
            ->defaultSort('ordem')
            ->paginated(false)
            ->columns([
                TextColumn::make('titulo')
                    ->label('Serviço')
                    ->description(fn (Servico $record) => $record->resumo)
                    ->searchable(),
                TextColumn::make('categoria')
                    ->label('Categoria')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Servico::CATEGORIAS[$state] ?? $state),
                ToggleColumn::make('destaque')
                    ->label('Na inicial'),
                ToggleColumn::make('ativo')
                    ->label('No site'),
            ])
            ->filters([
                SelectFilter::make('categoria')
                    ->label('Categoria')
                    ->options(Servico::CATEGORIAS),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalWidth('3xl'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageServicos::route('/'),
        ];
    }
}
