<?php

namespace Tests\Feature;

use App\Conteudo\FormularioContato;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Formulário de contato no servidor (antes no contato.js). */
class FormularioContatoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-11-30 10:00', 'America/Sao_Paulo'));   // segunda-feira
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function valido(array $extra = []): array
    {
        return array_merge([
            'nome' => 'Maria da Silva',
            'email' => 'maria@email.com',
            'telefone' => '(27) 99999-1234',
            'assunto' => 'Renovação',
            'dataPreferida' => '2026-12-02',   // quarta
            'mensagem' => 'Quero renovar minha CNH.',
            'canal' => 'whatsapp',
            'aceite' => '1',
        ], $extra);
    }

    private function erros(array $entrada): array
    {
        return FormularioContato::validar($entrada, now())['erros'];
    }

    // ---------- Regras (as mesmas do contato.js) ----------

    public function test_dados_validos_nao_tem_erro(): void
    {
        $this->assertSame([], $this->erros($this->valido()));
    }

    public function test_regras_e_mensagens_de_cada_campo(): void
    {
        $casos = [
            ['nome', '', 'Informe seu nome.'],
            ['nome', 'Maria123', 'Use apenas letras no nome.'],
            ['nome', 'Maria', 'Informe nome e sobrenome.'],
            ['email', '', 'Informe seu e-mail.'],
            ['email', 'maria@', 'Digite um e-mail válido (ex.: nome@email.com).'],
            ['telefone', '', 'Informe seu telefone.'],
            ['telefone', '2799', 'Informe o DDD e o número.'],
            ['telefone', '(05) 3120-3502', 'DDD inválido.'],
            ['telefone', '(27) 89999-1234', 'Celular deve começar com 9 após o DDD.'],
            ['assunto', 'Inventado', 'Selecione um assunto.'],
            ['dataPreferida', '', 'Escolha uma data de preferência.'],
            ['dataPreferida', '2026-11-27', 'A data não pode estar no passado.'],
            ['dataPreferida', '2026-12-05', 'Atendemos apenas de segunda a sexta.'],
            ['dataPreferida', '2026-02-31', 'Data inválida.'],
            ['mensagem', 'Oi', 'A mensagem deve ter pelo menos 10 caracteres.'],
            ['aceite', '', 'É necessário aceitar a Política de Privacidade.'],
        ];

        foreach ($casos as [$campo, $valor, $mensagem]) {
            $this->assertSame($mensagem, $this->erros($this->valido([$campo => $valor]))[$campo] ?? null, "{$campo} = '{$valor}'");
        }
    }

    public function test_duvidas_e_outro_nao_pedem_data(): void
    {
        $this->assertSame([], $this->erros($this->valido(['assunto' => 'Dúvidas', 'dataPreferida' => ''])));
        $this->assertSame([], $this->erros($this->valido(['assunto' => 'Outro', 'dataPreferida' => '2020-01-01'])));
    }

    public function test_mensagem_montada_igual_ao_js(): void
    {
        $dados = FormularioContato::validar($this->valido(), now())['dados'];

        $this->assertSame(implode("\n", [
            'Olá! Vim pelo site da Clinitran e gostaria de atendimento.',
            '',
            'Nome: Maria da Silva',
            'E-mail: maria@email.com',
            'Telefone: (27) 99999-1234',
            'Assunto: Renovação',
            'Data de preferência: 02/12/2026',
            '',
            'Mensagem: Quero renovar minha CNH.',
        ]), FormularioContato::mensagem($dados));
    }

    // ---------- Envio pela página ----------

    public function test_envio_valido_mostra_resumo_e_link_do_whatsapp(): void
    {
        $html = $this->post('/contato', $this->valido())->assertOk()->getContent();

        $this->assertStringContainsString('Tudo certo, Maria! Sua mensagem está pronta.', $html);
        $this->assertStringContainsString('<li>Data de preferência: 02/12/2026</li>', $html);
        $this->assertStringContainsString('href="https://wa.me/5527998330777?text=Ol%C3%A1%21%20Vim%20pelo%20site', $html);
        $this->assertStringContainsString('Abrir o WhatsApp', $html);
        // O formulário volta vazio.
        $this->assertStringNotContainsString('value="Maria da Silva"', $html);
    }

    public function test_envio_por_email_usa_mailto(): void
    {
        $this->post('/contato', $this->valido(['canal' => 'email']))
            ->assertSee('href="mailto:contato@clinitran.com.br?subject=Contato%20pelo%20site%20-%20Renova%C3%A7%C3%A3o&amp;body=', false)
            ->assertSee('Abrir meu e-mail');
    }

    public function test_envio_com_erro_mostra_os_erros_e_mantem_o_que_foi_digitado(): void
    {
        $html = $this->post('/contato', $this->valido(['email' => 'errado', 'nome' => 'Maria']))->assertOk()->getContent();

        $this->assertStringContainsString('Verifique os campos destacados em vermelho.', $html);
        $this->assertStringContainsString('Informe nome e sobrenome.', $html);
        $this->assertStringContainsString('Digite um e-mail válido', $html);
        $this->assertMatchesRegularExpression('#class="form-control is-invalid" id="email" name="email" value="errado"#', $html);
        $this->assertStringContainsString('Quero renovar minha CNH.</textarea>', $html);
        $this->assertStringNotContainsString('wa.me/5527998330777?text=', $html);
    }

    public function test_nada_do_que_foi_digitado_fica_na_sessao(): void
    {
        $this->post('/contato', $this->valido(['nome' => 'Maria']));   // com erro
        $this->post('/contato', $this->valido());                      // válido

        $sessao = json_encode(session()->all());
        $this->assertStringNotContainsString('Maria', $sessao);
        $this->assertStringNotContainsString('maria@email.com', $sessao);
    }

    public function test_robo_que_preenche_a_armadilha_nao_recebe_link(): void
    {
        $this->post('/contato', $this->valido(['empresaSite' => 'spam']))
            ->assertOk()
            ->assertSee('Obrigado!')
            ->assertDontSee('wa.me/5527998330777?text=', false);
    }

    public function test_html_digitado_e_escapado(): void
    {
        $this->post('/contato', $this->valido(['mensagem' => '<script>alert(1)</script> e mais texto']))
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_limite_de_envios_por_minuto(): void
    {
        foreach (range(1, 10) as $_) {
            $this->post('/contato', $this->valido())->assertOk();
        }

        $this->post('/contato', $this->valido())->assertStatus(429);
    }

    // ---------- Preenchimento vindo de serviços e do simulador ----------

    public function test_assunto_e_mensagem_vindos_de_outra_pagina(): void
    {
        $html = $this->get('/contato?assunto=Renova%C3%A7%C3%A3o&mensagem=Ol%C3%A1%21%20Gostaria%20de%20agendar.')->getContent();

        $this->assertMatchesRegularExpression('#<option value="Renovação"\s+selected#', $html);
        $this->assertStringContainsString('Olá! Gostaria de agendar.</textarea>', $html);
        $this->assertMatchesRegularExpression('#id="nome"[^>]*autofocus#', $html);
    }

    public function test_assunto_fora_da_lista_e_ignorado(): void
    {
        $this->assertDoesNotMatchRegularExpression('#selected#', $this->get('/contato?assunto=Hackear')->getContent());
    }

    // ---------- Mapa sob demanda ----------

    public function test_mapa_so_carrega_quando_pedido(): void
    {
        $this->get('/contato')->assertDontSee('<iframe', false)->assertSee('id="btnMapa"', false);

        $this->get('/contato?mapa=1')
            ->assertSee('<iframe class="mapa"', false)
            ->assertSee('src="https://www.google.com/maps?q=R.%20Ettore%20Dalmaschio', false)
            ->assertSee('sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"', false);
    }

    // ---------- Política de privacidade já gravada no banco ----------

    public function test_migration_corrige_so_os_trechos_originais_da_politica(): void
    {
        $migration = require database_path('migrations/2026_11_30_144046_atualiza_politica_de_privacidade_sem_javascript.php');
        $antigo = "Intro.\n\nEste site **não grava nem envia** os seus dados para servidores. Ao confirmar, a mensagem é aberta no seu WhatsApp ou no seu aplicativo de e-mail, e **você decide** se quer enviá-la à clínica.\n\nO site guarda no seu navegador somente a sua preferência de tema (claro ou escuro). Não usamos cookies de rastreamento.";
        $texto = \App\Models\Texto::create(['pagina' => 'global', 'chave' => 'privacidade.texto', 'secao' => 'x', 'rotulo' => 'x', 'tipo' => 'markdown', 'valor' => $antigo]);

        $migration->up();
        $valor = $texto->fresh()->valor;
        $this->assertStringStartsWith('Intro.', $valor);
        $this->assertStringContainsString('passam pelo nosso servidor só para conferir os campos', $valor);
        $this->assertStringContainsString('um cookie técnico de sessão', $valor);
        $this->assertStringNotContainsString('não grava nem envia', $valor);

        // Texto reescrito pelo cliente não é tocado.
        $texto->update(['valor' => 'Política própria do cliente.']);
        $migration->up();
        $this->assertSame('Política própria do cliente.', $texto->fresh()->valor);
    }
}
