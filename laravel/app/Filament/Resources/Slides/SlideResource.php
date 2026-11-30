<?php

namespace App\Filament\Resources\Slides;

use App\Filament\Resources\Slides\Pages\ManageSlides;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

/**
 * Carrossel da página inicial no painel: imagem, descrição, título e texto
 * de cada slide, com reordenação por arrastar.
 */
class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static ?string $slug = 'carrossel';

    protected static ?string $modelLabel = 'slide';

    protected static ?string $pluralModelLabel = 'slides do carrossel';

    protected static ?string $navigationLabel = 'Carrossel';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'titulo';

    /** Formatos aceitos. SVG fica de fora: pode conter script. */
    public const TIPOS_IMAGEM = ['image/jpeg', 'image/png', 'image/webp'];

    public const TAMANHO_MAXIMO_KB = 2048;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('imagem')
                    ->label('Imagem')
                    ->image()
                    ->disk(Slide::DISCO)
                    ->directory(Slide::DIRETORIO)
                    ->visibility('public')
                    ->acceptedFileTypes(self::TIPOS_IMAGEM)
                    ->maxSize(self::TAMANHO_MAXIMO_KB)
                    // O carrossel tem proporção 12:5 (1200 × 500).
                    ->imageCropAspectRatio('12:5')
                    ->imageResizeTargetWidth('1200')
                    ->imageResizeTargetHeight('500')
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions(['12:5'])
                    ->required()
                    ->helperText('JPG, PNG ou WebP de até 2 MB. A imagem é recortada no formato do carrossel (1200 × 500).'),

                Textarea::make('alt')
                    ->label('Descrição da imagem')
                    ->required()
                    ->maxLength(200)
                    ->rows(2)
                    ->helperText('Descreva o que aparece na imagem. É lido para pessoas cegas e ajuda o Google.'),

                TextInput::make('titulo')
                    ->label('Título')
                    ->required()
                    ->maxLength(150),

                TextInput::make('texto')
                    ->label('Texto')
                    ->required()
                    ->maxLength(150),

                Toggle::make('ativo')
                    ->label('Mostrar no site')
                    ->default(true)
                    ->disabled(fn (?Slide $record) => $record?->eUltimoAtivo() ?? false)
                    ->helperText(fn (?Slide $record) => $record?->eUltimoAtivo()
                        ? 'Este é o único slide visível. O carrossel precisa de pelo menos um.'
                        : null),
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
                ImageColumn::make('imagem')
                    ->label('')
                    ->disk(Slide::DISCO)
                    ->imageHeight(50),
                TextColumn::make('titulo')
                    ->label('Título')
                    ->description(fn (Slide $record) => $record->texto),
                ToggleColumn::make('ativo')
                    ->label('No site')
                    ->disabled(fn (Slide $record) => $record->eUltimoAtivo()),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalWidth('2xl'),
                DeleteAction::make()
                    ->hidden(fn (Slide $record) => $record->eUltimoAtivo()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSlides::route('/'),
        ];
    }
}
