<?php

namespace App\Filament\Resources\Cores;

use App\Filament\Resources\Cores\Pages\ManageCores;
use App\Models\Cor;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * Paleta da marca no painel.
 *
 * O cliente só edita o valor de cada cor. Criar ou excluir cores não faz
 * sentido aqui: cada chave corresponde a uma variável usada no style.css.
 */
class CorResource extends Resource
{
    protected static ?string $model = Cor::class;

    protected static ?string $slug = 'cores';

    protected static ?string $modelLabel = 'cor';

    protected static ?string $pluralModelLabel = 'cores do site';

    protected static ?string $navigationLabel = 'Cores do site';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'rotulo';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rotulo')
                    ->label('Cor')
                    ->disabled()
                    ->dehydrated(false),
                ColorPicker::make('valor')
                    ->label('Valor')
                    ->hex()
                    ->required()
                    ->regex(Cor::FORMATO_VALOR)
                    ->validationMessages([
                        'regex' => 'Use o formato #RRGGBB, por exemplo #E07B2E.',
                    ])
                    ->helperText('A mudança aparece no site assim que você salvar.'),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('ordem')
            ->paginated(false)
            ->columns([
                ColorColumn::make('valor')
                    ->label('')
                    ->width('1%'),
                TextColumn::make('rotulo')
                    ->label('Cor'),
                TextColumn::make('codigo')
                    ->label('Código')
                    ->state(fn (Cor $record): string => $record->valor)
                    ->fontFamily(FontFamily::Mono)
                    ->copyable(),
                TextColumn::make('updated_at')
                    ->label('Alterada em')
                    ->since()
                    ->dateTimeTooltip('d/m/Y H:i'),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalWidth('md'),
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
            'index' => ManageCores::route('/'),
        ];
    }
}
