<?php

namespace Tests\Feature;

use App\Filament\Resources\Slides\Pages\ManageSlides;
use App\Models\Slide;
use App\Models\User;
use Database\Seeders\SlideSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CarrosselTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(Slide::DISCO);
    }

    private function entrar(): void
    {
        $this->actingAs(User::factory()->create());
    }

    private function dadosDoSlide(array $extra = []): array
    {
        return array_merge([
            'imagem' => UploadedFile::fake()->image('foto.jpg', 1200, 500),
            'alt' => 'Fachada da clínica',
            'titulo' => 'Nova fachada',
            'texto' => 'Venha nos visitar.',
            'ativo' => true,
        ], $extra);
    }

    // ---------- Site ----------

    public function test_sem_slides_cadastrados_mostra_os_originais(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('imagens/slide-1.svg')
            ->assertSee('A visão em primeiro lugar');
    }

    public function test_seeder_cria_os_3_slides_e_copia_as_imagens(): void
    {
        $this->seed(SlideSeeder::class);

        $this->assertSame(3, Slide::count());
        Storage::disk(Slide::DISCO)->assertExists('slides/slide-1.svg');
        $this->get('/')->assertSee('uploads/slides/slide-1.svg');
    }

    public function test_seeder_nao_mexe_em_slides_existentes(): void
    {
        $this->seed(SlideSeeder::class);
        Slide::first()->update(['titulo' => 'Meu título']);

        $this->seed(SlideSeeder::class);

        $this->assertSame(3, Slide::count());
        $this->assertSame('Meu título', Slide::orderBy('ordem')->first()->titulo);
    }

    public function test_slide_desativado_nao_aparece(): void
    {
        $this->seed(SlideSeeder::class);
        Slide::where('titulo', 'Todas as categorias')->update(['ativo' => false]);

        $this->get('/')
            ->assertDontSee('Todas as categorias')
            ->assertSee('A visão em primeiro lugar');
    }

    public function test_com_um_slide_so_esconde_setas_e_marcadores(): void
    {
        $this->seed(SlideSeeder::class);
        Slide::where('ordem', '>', 1)->update(['ativo' => false]);

        $this->get('/')
            ->assertSee('carrossel-trilho', false)
            ->assertDontSee('carousel-indicators', false)
            ->assertDontSee('carousel-control-next', false);
    }

    public function test_slides_seguem_a_ordem(): void
    {
        $this->seed(SlideSeeder::class);
        Slide::where('titulo', 'Trânsito mais seguro')->update(['ordem' => 0]);

        $html = $this->get('/')->getContent();

        $this->assertLessThan(strpos($html, 'A visão em primeiro lugar'), strpos($html, 'Trânsito mais seguro'));
    }

    public function test_html_no_titulo_e_na_descricao_e_escapado(): void
    {
        $this->seed(SlideSeeder::class);
        Slide::first()->update(['titulo' => '<b>x</b>', 'alt' => '"><script>alert(1)</script>']);

        $this->get('/')
            ->assertDontSee('<b>x</b>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    // ---------- Arquivos ----------

    public function test_trocar_a_imagem_apaga_o_arquivo_antigo(): void
    {
        $this->seed(SlideSeeder::class);
        $slide = Slide::first();
        Storage::disk(Slide::DISCO)->put('slides/nova.jpg', 'x');

        $slide->update(['imagem' => 'slides/nova.jpg']);

        Storage::disk(Slide::DISCO)->assertMissing('slides/slide-1.svg');
        Storage::disk(Slide::DISCO)->assertExists('slides/nova.jpg');
    }

    public function test_excluir_o_slide_apaga_a_imagem(): void
    {
        $this->seed(SlideSeeder::class);

        Slide::where('ordem', 2)->first()->delete();

        Storage::disk(Slide::DISCO)->assertMissing('slides/slide-2.svg');
    }

    // ---------- Painel ----------

    public function test_visitante_sem_login_e_mandado_para_o_login(): void
    {
        $this->get('/admin/carrossel')->assertRedirect('/admin/login');
    }

    public function test_usuario_logado_ve_os_slides(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();

        $this->get('/admin/carrossel')
            ->assertOk()
            ->assertSee('A visão em primeiro lugar');
    }

    public function test_criar_slide_com_upload(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();

        Livewire::test(ManageSlides::class)
            ->callAction('create', data: $this->dadosDoSlide())
            ->assertHasNoFormErrors();

        $slide = Slide::where('titulo', 'Nova fachada')->firstOrFail();
        $this->assertSame(4, $slide->ordem);
        $this->assertStringStartsWith('slides/', $slide->imagem);
        Storage::disk(Slide::DISCO)->assertExists($slide->imagem);

        $this->get('/')
            ->assertSee('Nova fachada')
            ->assertSee('uploads/'.$slide->imagem);
    }

    public function test_recusa_svg_e_arquivo_grande_demais(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();

        Livewire::test(ManageSlides::class)
            ->callAction('create', data: $this->dadosDoSlide([
                'imagem' => UploadedFile::fake()->create('desenho.svg', 10, 'image/svg+xml'),
            ]))
            ->assertHasFormErrors(['imagem']);

        Livewire::test(ManageSlides::class)
            ->callAction('create', data: $this->dadosDoSlide([
                'imagem' => UploadedFile::fake()->image('enorme.jpg', 1200, 500)->size(3000),
            ]))
            ->assertHasFormErrors(['imagem']);

        $this->assertSame(3, Slide::count());
    }

    public function test_exige_descricao_da_imagem(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();

        Livewire::test(ManageSlides::class)
            ->callAction('create', data: $this->dadosDoSlide(['alt' => '']))
            ->assertHasFormErrors(['alt' => 'required']);
    }

    public function test_nao_permite_apagar_o_ultimo_slide_ativo(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();
        Slide::where('ordem', '>', 1)->update(['ativo' => false]);
        $ultimo = Slide::where('ativo', true)->first();
        $outro = Slide::where('ativo', false)->first();

        Livewire::test(ManageSlides::class)
            ->assertActionHidden(TestAction::make('delete')->table($ultimo))
            ->assertActionVisible(TestAction::make('delete')->table($outro));
    }

    public function test_nao_permite_desativar_o_ultimo_slide_ativo_nem_pela_requisicao(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();
        Slide::where('ordem', '>', 1)->update(['ativo' => false]);
        $ultimo = Slide::where('ativo', true)->first();

        // Mesmo enviando a alteração direto (sem a interface), o servidor recusa.
        Livewire::test(ManageSlides::class)
            ->call('updateTableColumnState', 'ativo', (string) $ultimo->getKey(), false);

        $this->assertTrue($ultimo->fresh()->ativo);
    }

    public function test_restaurar_slides_originais(): void
    {
        $this->seed(SlideSeeder::class);
        $this->entrar();
        Slide::first()->update(['titulo' => 'Mudado']);
        Slide::create(['imagem' => 'slides/extra.jpg', 'alt' => 'a', 'titulo' => 'Extra', 'texto' => 'b']);

        Livewire::test(ManageSlides::class)->callAction('restaurarSlides');

        $this->assertSame(3, Slide::count());
        $this->assertSame(['A visão em primeiro lugar', 'Todas as categorias', 'Trânsito mais seguro'],
            Slide::orderBy('ordem')->pluck('titulo')->all());
        Storage::disk(Slide::DISCO)->assertExists('slides/slide-1.svg');
    }
}
