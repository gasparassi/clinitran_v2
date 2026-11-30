<?php

namespace Tests\Feature;

use App\Filament\Resources\Textos\Pages\ManageTextos;
use App\Models\Contato;
use App\Models\Texto;
use App\Models\User;
use Database\Seeders\ContatoSeeder;
use Database\Seeders\TextoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PaginaSobreTest extends TestCase
{
    use RefreshDatabase;

    private function texto(string $chave): Texto
    {
        return Texto::where('pagina', 'sobre')->where('chave', $chave)->firstOrFail();
    }

    // ---------- Página ----------

    public function test_pagina_responde_com_o_conteudo_original(): void
    {
        $response = $this->get('/sobre')
            ->assertOk()
            ->assertSee('<title>Sobre nós | Clinitran Exames</title>', false)
            ->assertSee('<h1 id="tituloPagina">Conheça a Clinitran</h1>', false)
            ->assertSee('<p>A <strong>Clinitran Exames</strong> nasceu no bairro Vila Nova', false)
            ->assertSee('<strong>volante com um olho no centro</strong>', false)
            ->assertSee('imagens/clinica.svg')
            ->assertSee('<span><strong>Vila Nova</strong> Colatina (ES)</span>', false)
            ->assertSee('<li>Ética e transparência</li>', false)
            ->assertSee('id="figuraClinica"', false)
            ->assertDontSee('js/sobre.js');   // efeitos agora em CSS

        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $response->getContent());
    }

    public function test_numeros_e_horas_calculadas_do_horario(): void
    {
        $this->get('/sobre')
            ->assertSee('<span class="numero">5</span>', false)
            ->assertSee('<span class="numero">2</span>', false)
            ->assertSee('<span class="numero">9</span>', false);

        $this->seed(ContatoSeeder::class);
        Contato::first()->update(['abre' => 7, 'fecha' => 19]);

        $this->get('/sobre')->assertSee('<span class="numero">12</span>', false)->assertDontSee('<span class="numero">9</span>', false);
    }

    public function test_textos_vem_do_banco(): void
    {
        $this->seed(TextoSeeder::class);
        $this->texto('missao.titulo')->update(['valor' => 'Nossa missão']);
        $this->texto('lista_valores.itens')->update(['valor' => "Pontualidade\nCuidado"]);
        $this->texto('numero_1.valor')->update(['valor' => '7']);

        $this->get('/sobre')
            ->assertSee('<h3 class="card-title">Nossa missão</h3>', false)
            ->assertSee('<li>Pontualidade</li>', false)
            ->assertDontSee('Ética e transparência')
            ->assertSee('<span class="numero">7</span>', false);
    }

    public function test_historia_escapa_html(): void
    {
        $this->seed(TextoSeeder::class);
        $this->texto('historia.texto')->update(['valor' => "<img src=x onerror=alert(1)>\n\nTexto **ok**"]);

        $this->get('/sobre')
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('<strong>ok</strong>', false);
    }

    public function test_endereco_antigo_redireciona(): void
    {
        $this->get('/paginas/sobre.html')->assertStatus(301)->assertRedirect(route('sobre'));
    }

    public function test_links_do_site_apontam_para_a_nova_pagina(): void
    {
        $this->get('/')
            ->assertSee('href="'.route('sobre').'"', false)
            ->assertDontSee('paginas/sobre.html');
    }

    // ---------- Painel: número ----------

    public function test_painel_aceita_so_numero_inteiro_positivo(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());
        $campo = $this->texto('numero_2.valor');

        foreach (['abc', '-1', '2.5'] as $invalido) {
            Livewire::test(ManageTextos::class)
                ->callAction(TestAction::make('edit')->table($campo), data: ['valor' => $invalido])
                ->assertHasFormErrors(['valor']);
        }

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($campo), data: ['valor' => '3'])
            ->assertHasNoFormErrors();

        $this->assertSame('3', $campo->fresh()->valor);
    }

    // ---------- Painel: imagem ----------

    public function test_trocar_imagem_pelo_painel_e_restaurar_a_original(): void
    {
        $disco = Storage::fake(Texto::DISCO_IMAGENS);
        $disco->put('imagens/clinica.svg', '<svg/>');   // a ilustração original
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());
        $campo = $this->texto('historia.imagem');

        // 1. Envia uma foto
        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($campo), data: [
                'valor' => UploadedFile::fake()->image('fachada.jpg', 1200, 900),
            ])
            ->assertHasNoFormErrors();

        $primeira = $campo->fresh()->valor;
        $this->assertStringStartsWith('uploads/paginas/', $primeira);
        $disco->assertExists($primeira);
        $disco->assertExists('imagens/clinica.svg');   // a original continua lá
        $this->get('/sobre')->assertSee($primeira);

        // 2. Troca por outra: a anterior é apagada
        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($campo->fresh()), data: [
                'valor' => UploadedFile::fake()->image('outra.png', 1200, 900),
            ])
            ->assertHasNoFormErrors();
        $disco->assertMissing($primeira);

        // 3. Restaurar original: volta à ilustração e apaga a enviada
        $segunda = $campo->fresh()->valor;
        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('restaurarOriginal')->table($campo->fresh()));

        $this->assertSame('imagens/clinica.svg', $campo->fresh()->valor);
        $disco->assertMissing($segunda);
        $disco->assertExists('imagens/clinica.svg');
    }

    public function test_imagem_recusa_svg_e_arquivo_grande(): void
    {
        Storage::fake(Texto::DISCO_IMAGENS);
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());
        $campo = $this->texto('historia.imagem');

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($campo), data: [
                'valor' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml'),
            ])
            ->assertHasFormErrors(['valor']);

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($campo), data: [
                'valor' => UploadedFile::fake()->image('enorme.jpg', 1200, 900)->size(3000),
            ])
            ->assertHasFormErrors(['valor']);

        $this->assertSame('imagens/clinica.svg', $campo->fresh()->valor);
    }
}
