<?php

namespace App\Filament\Pages;

use App\Models\Contato;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Página do painel com os dados de contato da clínica.
 *
 * Os dados aparecem no rodapé, nos botões de WhatsApp, no formulário e no
 * mapa da página de contato e no aviso de "aberto/fechado".
 */
class DadosContato extends Page
{
    protected static ?string $slug = 'contato';

    protected static ?string $title = 'Dados de contato';

    protected static ?string $navigationLabel = 'Dados de contato';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static ?int $navigationSort = 4;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $contato = Contato::atual();

        $this->form->fill([
            ...$contato->only(array_keys(Contato::PADRAO)),
            'whatsapp' => $contato->whatsappFormatado(),
            'telefone' => $contato->telefoneFormatado(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $horas = collect(range(0, 23))->mapWithKeys(fn (int $h) => [$h => "{$h}h"])->all();

        return $schema
            ->statePath('data')
            ->components([
                Section::make('Telefones')
                    ->description('Com DDD. Pode digitar com ou sem parênteses, espaços e traço.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('whatsapp')
                            ->label('WhatsApp')
                            ->tel()
                            ->required()
                            ->placeholder('(27) 99833-0777')
                            ->rule(self::regraTelefone()),
                        TextInput::make('telefone')
                            ->label('Telefone fixo')
                            ->tel()
                            ->required()
                            ->placeholder('(27) 3120-3502')
                            ->rule(self::regraTelefone()),
                    ]),

                Section::make('E-mail e endereço')
                    ->schema([
                        TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->required()
                            ->maxLength(120),
                        TextInput::make('endereco')
                            ->label('Endereço completo')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Usado no mapa e no botão "copiar endereço" da página de contato.'),
                        TextInput::make('endereco_curto')
                            ->label('Endereço curto')
                            ->required()
                            ->maxLength(100)
                            ->helperText('Aparece no rodapé. Ex.: Vila Nova, Colatina (ES).'),
                    ]),

                Section::make('Horário de atendimento (segunda a sexta)')
                    ->description('Usado no rodapé e no aviso "Aberto agora / Fechado agora" do site.')
                    ->columns(2)
                    ->schema([
                        Select::make('abre')
                            ->label('Abre às')
                            ->options($horas)
                            ->required(),
                        Select::make('fecha')
                            ->label('Fecha às')
                            ->options($horas)
                            ->required()
                            ->gt('abre')
                            ->validationMessages(['gt' => 'O horário de fechar precisa ser depois do de abrir.']),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('salvar')
                ->footer([
                    Actions::make([
                        Action::make('salvar')
                            ->label('Salvar')
                            ->submit('salvar'),
                        Action::make('verSite')
                            ->label('Ver o site')
                            ->color('gray')
                            ->url(route('inicio'), shouldOpenInNewTab: true),
                    ]),
                ]),
        ]);
    }

    public function salvar(): void
    {
        $dados = $this->form->getState();

        $contato = Contato::query()->first() ?? new Contato;
        $contato->fill($dados)->save();

        // Mostra os telefones já no formato padrão.
        $this->form->fill([
            ...$dados,
            'whatsapp' => $contato->whatsappFormatado(),
            'telefone' => $contato->telefoneFormatado(),
        ]);

        Notification::make()->title('Dados de contato salvos')->success()->send();
    }

    /**
     * Aceita qualquer formatação, desde que sobrem 10 ou 11 dígitos (DDD + número).
     *
     * O Filament avalia a closure de fora; a de dentro é a regra de validação.
     */
    private static function regraTelefone(): Closure
    {
        return fn () => function (string $atributo, mixed $valor, Closure $falhar): void {
            if (! preg_match(Contato::FORMATO_TELEFONE, Contato::somenteDigitos((string) $valor))) {
                $falhar('Informe DDD e número, por exemplo (27) 3120-3502.');
            }
        };
    }
}
