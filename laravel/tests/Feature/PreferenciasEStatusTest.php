<?php

namespace Tests\Feature;

use App\Models\Contato;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreferenciasEStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ---------- Tema ----------

    public function test_tema_claro_por_padrao_sem_script_no_head(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="pt-BR" data-bs-theme="light"', $html);
        $this->assertStringNotContainsString('tema.js', $html);
        $this->assertStringContainsString('aria-label="Ativar tema escuro"', $html);
    }

    public function test_segue_o_tema_do_sistema_quando_o_navegador_informa(): void
    {
        $this->get('/', ['Sec-CH-Prefers-Color-Scheme' => 'dark'])
            ->assertSee('data-bs-theme="dark"', false)
            ->assertHeader('Accept-CH', 'Sec-CH-Prefers-Color-Scheme');
    }

    public function test_link_de_tema_grava_cookie_e_volta_para_a_pagina(): void
    {
        $resposta = $this->get('/preferencias/tema?voltar=/servicos?categoria=exames');

        $resposta->assertRedirect('/servicos?categoria=exames')->assertCookie('tema', 'dark');

        $this->withCookie('tema', 'dark')->get('/servicos')
            ->assertSee('data-bs-theme="dark"', false)
            ->assertSee('aria-label="Ativar tema claro"', false)
            ->assertSee('bi-sun', false);

        $this->withCookie('tema', 'dark')->get('/preferencias/tema?voltar=/')->assertCookie('tema', 'light');
    }

    public function test_nao_redireciona_para_fora_do_site(): void
    {
        foreach (['https://malicioso.com', '//malicioso.com', '/\\malicioso.com', "/\nx", 'javascript:alert(1)'] as $voltar) {
            $this->get('/preferencias/tema?voltar='.urlencode($voltar))->assertRedirect('/');
        }
    }

    // ---------- Animação ----------

    public function test_pausar_animacao_tira_o_video_da_pagina(): void
    {
        $this->get('/')
            ->assertSee('<video', false)
            ->assertSee('Pausar animação');

        $this->get('/preferencias/animacao?voltar=/')->assertRedirect('/')->assertCookie('animacao', 'pausada');

        $this->withCookie('animacao', 'pausada')->get('/')
            ->assertDontSee('<video', false)
            ->assertSee('Reproduzir animação')
            ->assertSee('animacao-pausada', false);
    }

    // ---------- Status ----------

    public function test_status_aberto_em_dia_util_no_horario(): void
    {
        $contato = new Contato(Contato::PADRAO);

        $quarta10h = Carbon::parse('2026-12-02 10:00', 'America/Sao_Paulo');
        $this->assertSame(['aberto' => true, 'texto' => 'Aberto agora · atendemos até as 17h'], $contato->statusAtendimento($quarta10h));
    }

    public function test_status_fechado_mostra_a_proxima_abertura(): void
    {
        $contato = new Contato(Contato::PADRAO);
        $casos = [
            '2026-12-02 07:30' => 'abrimos hoje às 8h',            // quarta, antes de abrir
            '2026-12-02 17:00' => 'abrimos amanhã às 8h',          // quarta, depois de fechar
            '2026-12-04 18:00' => 'abrimos segunda-feira às 8h',   // sexta à noite
            '2026-12-05 12:00' => 'abrimos segunda-feira às 8h',   // sábado
            '2026-12-06 12:00' => 'abrimos amanhã às 8h',          // domingo
        ];

        foreach ($casos as $quando => $esperado) {
            $status = $contato->statusAtendimento(Carbon::parse($quando, 'America/Sao_Paulo'));
            $this->assertFalse($status['aberto'], $quando);
            $this->assertSame("Fechado agora · {$esperado}", $status['texto'], $quando);
        }
    }

    public function test_paginas_mostram_o_status_e_o_dia_de_hoje(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-05 12:00', 'America/Sao_Paulo'));   // sábado

        $this->get('/')->assertSee('Fechado agora · abrimos segunda-feira às 8h')->assertDontSee('Verificando horário');

        $html = $this->get('/contato')->getContent();
        $this->assertStringContainsString('status-pill status-claro fechado', $html);
        $this->assertMatchesRegularExpression('#<li class="hoje"><span>Sábado, domingo e feriados#', $html);
    }

    // ---------- Segurança ----------

    public function test_impede_abrir_o_site_dentro_de_iframe(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy', "frame-ancestors 'none'");
    }
}
