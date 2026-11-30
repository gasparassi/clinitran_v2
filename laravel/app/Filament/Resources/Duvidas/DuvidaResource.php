<?php

namespace App\Filament\Resources\Duvidas;

use App\Conteudo\Markdown;
use App\Filament\Resources\Duvidas\Pages\ManageDuvidas;
use App\Models\Duvida;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

/** Perguntas frequentes da página de dúvidas. */
class DuvidaResource extends Resource
{
    protected static ?string $model = Duvida::class;

    protected static ?string $slug = 'duvidas';

    protected static ?string $modelLabel = 'pergunta';

    protected static ?string $pluralModelLabel = 'dúvidas frequentes';

    protected static ?string $navigationLabel = 'Dúvidas frequentes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'pergunta';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('pergunta')
                    ->label('Pergunta')
                    ->required()
                    ->maxLength(200),

                MarkdownEditor::make('resposta')
                    ->label('Resposta')
                    ->required()
                    ->maxLength(2000)
                    ->toolbarButtons([
                        ['bold', 'italic', 'link'],
                        ['bulletList', 'orderedList'],
                        ['undo', 'redo'],
                    ])
                    ->helperText('Escreva '.implode(', ', Markdown::MARCADORES).' para inserir os dados de contato atuais.'),

                Toggle::make('ativo')
                    ->label('Mostrar no site')
                    ->default(true),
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
                TextColumn::make('pergunta')
                    ->label('Pergunta')
                    ->description(fn (Duvida $record) => str($record->resposta)->limit(120))
                    ->wrap()
                    ->searchable(['pergunta', 'resposta']),
                ToggleColumn::make('ativo')
                    ->label('No site'),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalWidth('2xl'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDuvidas::route('/'),
        ];
    }
}
