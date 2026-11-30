<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Verificações do site inteiro, depois de todas as páginas irem para Blade.
 */
class SiteCompletoTest extends TestCase
{
    use RefreshDatabase;

    private const PAGINAS = [
        'inicio' => '/',
        'servicos' => '/servicos',
        'simulador' => '/simulador',
        'sobre' => '/sobre',
        'duvidas' => '/duvidas',
        'contato' => '/contato',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
        $this->seed(DatabaseSeeder::class);   // banco como numa instalação nova
    }

    public function test_todas_as_paginas_respondem_e_marcam_o_menu(): void
    {
        foreach (self::PAGINAS as $nome => $endereco) {
            $html = $this->get($endereco)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, 'aria-current="page"') - ($nome === 'inicio' ? 0 : 1),
                "{$endereco}: o menu deve marcar uma página como atual");
            $this->assertMatchesRegularExpression('#<a class="nav-link active"\s+aria-current="page"\s+href="'.preg_quote(route($nome), '#').'"#', $html, $endereco);
        }
    }

    public function test_nenhuma_pagina_aponta_para_o_site_estatico(): void
    {
        foreach (self::PAGINAS as $endereco) {
            $html = $this->get($endereco)->getContent();

            $this->assertDoesNotMatchRegularExpression('#(href|src)="[^"]*paginas/#', $html, "{$endereco} ainda aponta para paginas/");
            $this->assertDoesNotMatchRegularExpression('#href="[^"]*(index|servicos|simulador|sobre|duvidas|contato)\.html#', $html, "{$endereco} ainda aponta para um .html");
        }
    }

    public function test_todas_as_paginas_carregam_os_dados_do_painel_antes_do_dados_js(): void
    {
        foreach (self::PAGINAS as $endereco) {
            $html = $this->get($endereco)->getContent();

            foreach (['css/tema.css', 'js/dados-contato.js', 'js/dados-servicos.js'] as $arquivo) {
                $this->assertStringContainsString($arquivo, $html, "{$endereco} sem {$arquivo}");
            }
            $this->assertLessThan(strpos($html, 'js/dados.js'), strpos($html, 'js/dados-servicos.js'), $endereco);
        }
    }

    public function test_todos_os_enderecos_antigos_redirecionam(): void
    {
        $this->get('/index.html')->assertRedirect('/');

        foreach (array_slice(self::PAGINAS, 1, preserve_keys: true) as $nome => $endereco) {
            $this->get("/paginas/{$nome}.html")->assertStatus(301)->assertRedirect(route($nome));
        }
    }
}
