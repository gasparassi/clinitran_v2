<?php

namespace Tests\Feature;

use App\Filament\Resources\Cores\Pages\ManageCores;
use App\Models\Cor;
use App\Models\User;
use Database\Seeders\CorSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PainelCoresTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CorSeeder::class);
    }

    private function laranja(): Cor
    {
        return Cor::where('chave', 'laranja')->firstOrFail();
    }

    public function test_visitante_sem_login_e_mandado_para_o_login(): void
    {
        $this->get('/admin/cores')->assertRedirect('/admin/login');
    }

    public function test_usuario_logado_ve_as_cores(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/cores')
            ->assertOk()
            ->assertSee('Laranja (principal)')
            ->assertSee('#E07B2E');
    }

    public function test_editar_uma_cor_muda_o_css_do_site(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageCores::class)
            ->callAction(TestAction::make('edit')->table($this->laranja()), data: ['valor' => '#1D5FA6'])
            ->assertHasNoFormErrors();

        $this->assertSame('#1D5FA6', $this->laranja()->valor);
        $this->get('/css/tema.css')->assertSee('--cl-laranja: #1D5FA6;', false);
    }

    public function test_recusa_valor_que_nao_e_cor_hex(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageCores::class)
            ->callAction(TestAction::make('edit')->table($this->laranja()), data: ['valor' => 'red;}body{'])
            ->assertHasFormErrors(['valor' => 'regex']);

        $this->assertSame('#E07B2E', $this->laranja()->valor);
    }

    public function test_nao_permite_criar_nem_excluir_cores(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageCores::class)
            ->assertActionDoesNotExist('create')
            ->assertActionDoesNotExist(TestAction::make('delete')->table($this->laranja()));
    }

    public function test_restaurar_cores_originais(): void
    {
        $this->actingAs(User::factory()->create());
        $this->laranja()->update(['valor' => '#000000']);

        Livewire::test(ManageCores::class)->callAction('restaurarPaleta');

        $this->assertSame('#E07B2E', $this->laranja()->valor);
        $this->get('/css/tema.css')->assertSee('--cl-laranja: #E07B2E;', false);
    }
}
