<?php

namespace Tests\Feature;

use App\Filament\Pages\DadosContato;
use App\Filament\Resources\Textos\Pages\ManageTextos;
use App\Models\Contato;
use App\Models\Texto;
use App\Models\User;
use Database\Seeders\ContatoSeeder;
use Database\Seeders\TextoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContatoEGlobaisTest extends TestCase
{
    use RefreshDatabase;

    private function global(string $chave): Texto
    {
        return Texto::where('pagina', 'global')->where('chave', $chave)->firstOrFail();
    }

    private function dadosValidos(array $extra = []): array
    {
        return array_merge([
            'whatsapp' => '(11) 91234-5678',
            'telefone' => '11 3333-4444',
            'email' => 'novo@clinitran.com.br',
            'endereco' => 'Av. Nova, 100 - Centro, Colatina - ES',
            'endereco_curto' => 'Centro, Colatina (ES)',
            'abre' => 7,
            'fecha' => 18,
        ], $extra);
    }

    // ---------- Formatação ----------

    public function test_formata_telefones(): void
    {
        $this->assertSame('(27) 3120-3502', Contato::formatarTelefone('2731203502'));
        $this->assertSame('(27) 99833-0777', Contato::formatarTelefone('27998330777'));
        $this->assertSame('27998330777', Contato::somenteDigitos('+55 (27) 99833-0777'));
    }

    // ---------- Site ----------

    public function test_sem_dados_no_banco_usa_os_originais(): void
    {
        $this->get('/')
            ->assertSee('(27) 3120-3502')
            ->assertSee('href="tel:+552731203502"', false)
            ->assertSee('https://wa.me/5527998330777')
            ->assertSee('Seg. a sex., 8h às 17h')
            ->assertSee('Vila Nova, Colatina (ES)');
    }

    public function test_contato_alterado_aparece_no_rodape_e_nos_botoes(): void
    {
        $this->seed(ContatoSeeder::class);
        Contato::first()->update($this->dadosValidos());

        $this->get('/')
            ->assertSee('(11) 3333-4444')
            ->assertSee('href="tel:+551133334444"', false)
            ->assertSee('https://wa.me/5511912345678')
            ->assertSee('mailto:novo@clinitran.com.br', false)
            ->assertSee('Seg. a sex., 7h às 18h')
            ->assertSee('Centro, Colatina (ES)')
            ->assertDontSee('5527998330777')
            ->assertDontSee('3120-3502');
    }

    public function test_javascript_recebe_os_dados_do_painel(): void
    {
        $this->seed(ContatoSeeder::class);
        Contato::first()->update($this->dadosValidos());

        $this->get('/js/dados-contato.js')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/javascript; charset=UTF-8')
            ->assertSee('window.CLINITRAN_CONTATO = Object.freeze(', false)
            ->assertSee('"whatsapp":"5511912345678"', false)
            ->assertSee('"abre":7', false)
            ->assertSee('"fecha":18', false);
    }

    public function test_javascript_nao_deixa_valor_escapar_da_string(): void
    {
        $this->seed(ContatoSeeder::class);
        Contato::first()->update(['endereco' => '"});alert(1);</script>']);

        $js = $this->get('/js/dados-contato.js')->getContent();

        $this->assertStringNotContainsString('"});alert', $js);
        $this->assertStringNotContainsString('</script>', $js);
    }

    public function test_layout_carrega_dados_de_contato_antes_do_dados_js(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertLessThan(strpos($html, 'js/dados.js'), strpos($html, 'js/dados-contato.js'));
    }

    public function test_textos_globais_vem_do_banco(): void
    {
        $this->seed(TextoSeeder::class);
        $this->global('marca.slogan')->update(['valor' => 'Exames de trânsito']);
        $this->global('rodape.copyright')->update(['valor' => 'Clinitran Ltda.']);
        $this->global('privacidade.titulo')->update(['valor' => 'Privacidade e LGPD']);

        $this->get('/')
            ->assertSee('<span class="marca-slogan">Exames de trânsito</span>', false)
            ->assertSee('Clinitran Ltda.')
            ->assertSee('Privacidade e LGPD');
    }

    public function test_politica_em_markdown_vira_html_com_email_atual(): void
    {
        $this->seed([ContatoSeeder::class, TextoSeeder::class]);
        Contato::first()->update(['email' => 'lgpd@clinitran.com.br']);

        // A política é uma página própria (antes era um modal com JavaScript).
        $this->get('/privacidade')
            ->assertOk()
            ->assertSee('<h3>Quais dados coletamos</h3>', false)
            ->assertSee('<strong>não grava nem envia</strong>', false)
            ->assertSee('<a href="mailto:lgpd@clinitran.com.br">lgpd@clinitran.com.br</a>', false)
            ->assertDontSee('{email}');
    }

    public function test_politica_nao_executa_html_nem_link_javascript(): void
    {
        $this->seed(TextoSeeder::class);
        $this->global('privacidade.texto')->update([
            'valor' => "<script>alert(1)</script>\n\n[clique](javascript:alert(2))",
        ]);

        $this->get('/privacidade')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('javascript:alert(2)', false);
    }

    // ---------- Painel: dados de contato ----------

    public function test_visitante_sem_login_e_mandado_para_o_login(): void
    {
        $this->get('/admin/contato')->assertRedirect('/admin/login');
    }

    public function test_painel_mostra_os_dados_formatados(): void
    {
        $this->seed(ContatoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(DadosContato::class)
            ->assertSchemaStateSet([
                'whatsapp' => '(27) 99833-0777',
                'telefone' => '(27) 3120-3502',
                'abre' => 8,
            ]);
    }

    public function test_salvar_pelo_painel_grava_so_digitos_e_muda_o_site(): void
    {
        $this->seed(ContatoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(DadosContato::class)
            ->fillForm($this->dadosValidos())
            ->call('salvar')
            ->assertHasNoFormErrors();

        $contato = Contato::first();
        $this->assertSame('11912345678', $contato->whatsapp);
        $this->assertSame('1133334444', $contato->telefone);
        $this->assertSame(1, Contato::count());

        $this->get('/')->assertSee('(11) 3333-4444');
        $this->get('/js/dados-contato.js')->assertSee('"whatsapp":"5511912345678"', false);
    }

    public function test_painel_recusa_dados_invalidos(): void
    {
        $this->seed(ContatoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(DadosContato::class)
            ->fillForm($this->dadosValidos([
                'whatsapp' => '99999',
                'email' => 'nao-e-email',
                'abre' => 18,
                'fecha' => 8,
            ]))
            ->call('salvar')
            ->assertHasFormErrors(['whatsapp', 'email' => 'email', 'fecha' => 'gt']);

        $this->assertSame('27998330777', Contato::first()->whatsapp);
    }

    // ---------- Painel: textos globais ----------

    public function test_textos_globais_aparecem_no_painel(): void
    {
        $this->seed(TextoSeeder::class);

        $this->actingAs(User::factory()->create())
            ->get('/admin/textos')
            ->assertOk()
            ->assertSee('Todas as páginas › Rodapé')
            ->assertSee('Página inicial › Topo da página');
    }

    public function test_editar_politica_pelo_painel(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($this->global('privacidade.texto')), data: [
                'valor' => "### Nova seção\n\nTexto **novo**.",
            ])
            ->assertHasNoFormErrors();

        $this->get('/privacidade')->assertSee('<h3>Nova seção</h3>', false);
    }
}
