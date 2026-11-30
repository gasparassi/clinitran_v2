<?php

namespace Tests\Feature;

use App\Models\Contato;
use App\Models\Texto;
use Database\Seeders\ContatoSeeder;
use Database\Seeders\TextoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginaContatoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_responde_com_o_conteudo_original(): void
    {
        $this->get('/contato')
            ->assertOk()
            ->assertSee('<title>Contato e agendamento | Clinitran Exames</title>', false)
            ->assertSee('Contato e agendamento')
            ->assertSee('R. Ettore Dalmaschio, 85 - Vila Nova, Colatina - ES, 29702-140')
            ->assertSee('(27) 99833-0777')
            ->assertSee('08h às 17h');
    }

    public function test_body_tem_a_classe_de_pagina_interna(): void
    {
        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $this->get('/contato')->getContent());
        $this->assertMatchesRegularExpression('#<body\s*>#', $this->get('/')->getContent());
    }

    public function test_marca_contato_no_menu_e_na_trilha(): void
    {
        $html = $this->get('/contato')->getContent();

        $this->assertMatchesRegularExpression('#<a class="nav-link active"\s+aria-current="page"\s+href="[^"]*/contato">Contato</a>#', $html);
        $this->assertStringContainsString('<li class="breadcrumb-item active" aria-current="page">Contato</li>', $html);
    }

    public function test_pagina_sem_javascript(): void
    {
        $html = $this->get('/contato')->getContent();

        foreach (['formContato', 'listaHorarios', 'enderecoClinica', 'btnMapa', 'mapaArea', 'grupoData', 'btnEnviar'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringContainsString('action="'.route('contato.enviar').'#formContato" method="post"', $html);
        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('Abrir no Google Maps', $html);
    }

    public function test_assuntos_tem_os_valores_que_os_links_usam(): void
    {
        $this->get('/contato')
            ->assertSee('value="Renovação"', false)
            ->assertSee('Renovação da CNH')
            ->assertSee('value="Primeira habilitação"', false)
            ->assertSee('value="Dúvidas"', false);
    }

    public function test_usa_os_dados_de_contato_do_painel(): void
    {
        $this->seed(ContatoSeeder::class);
        Contato::first()->update([
            'endereco' => 'Av. Nova, 100 - Centro, Colatina - ES',
            'whatsapp' => '11912345678',
            'abre' => 7,
            'fecha' => 18,
        ]);

        $this->get('/contato')
            ->assertSee('<address class="mb-1" id="enderecoClinica">Av. Nova, 100 - Centro, Colatina - ES</address>', false)
            ->assertSee('(11) 91234-5678')
            ->assertSee('07h às 18h')
            ->assertDontSee('Ettore Dalmaschio');
    }

    public function test_textos_da_pagina_vem_do_banco(): void
    {
        $this->seed(TextoSeeder::class);
        Texto::where('pagina', 'contato')->where('chave', 'cabecalho.titulo')->update(['valor' => 'Fale com a gente']);
        Texto::where('pagina', 'contato')->where('chave', 'formulario.botao')->update(['valor' => 'Montar mensagem']);
        cache()->flush();

        $this->get('/contato')
            ->assertSee('<h1 id="tituloPagina">Fale com a gente</h1>', false)
            ->assertSee('<span>Montar mensagem</span>', false);
    }

    public function test_endereco_antigo_redireciona_mantendo_os_parametros(): void
    {
        $this->get('/paginas/contato.html?assunto=Renova%C3%A7%C3%A3o&mensagem=Ol%C3%A1')
            ->assertStatus(301)
            ->assertRedirect(route('contato', ['assunto' => 'Renovação', 'mensagem' => 'Olá']));
    }

    public function test_links_do_site_apontam_para_a_nova_pagina(): void
    {
        $this->get('/')
            ->assertSee('href="'.route('contato').'"', false)
            ->assertDontSee('paginas/contato.html');
    }
}
