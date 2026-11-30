<?php

namespace Tests\Feature;

use App\Conteudo\SimuladorCnh;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Regras do simulador, portadas do simulador.js para PHP. */
class SimuladorCnhTest extends TestCase
{
    use RefreshDatabase;

    private Carbon $hoje;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hoje = Carbon::parse('2026-11-30 10:00', 'America/Sao_Paulo');
        Carbon::setTestNow($this->hoje);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function titulos(array $entrada): array
    {
        return array_column(SimuladorCnh::roteiro(SimuladorCnh::respostas($entrada), $this->hoje)['etapas'], 'titulo');
    }

    public function test_respostas_padrao_e_valores_invalidos(): void
    {
        $this->assertSame(['situacao' => 'renovacao', 'categoria' => 'B', 'nascimento' => '', 'remunerada' => false, 'categoriaAjustada' => false],
            SimuladorCnh::respostas([]));

        $r = SimuladorCnh::respostas(['situacao' => 'hackear', 'categoria' => 'Z']);
        $this->assertSame(['renovacao', 'B'], [$r['situacao'], $r['categoria']]);
    }

    public function test_categoria_e_ajustada_a_situacao(): void
    {
        $r = SimuladorCnh::respostas(['situacao' => 'mudanca', 'categoria' => 'B']);
        $this->assertSame('C', $r['categoria']);
        $this->assertTrue($r['categoriaAjustada']);

        $r = SimuladorCnh::respostas(['situacao' => 'primeira', 'categoria' => 'E']);
        $this->assertSame('A', $r['categoria']);

        $this->assertFalse(SimuladorCnh::respostas(['situacao' => 'adicao', 'categoria' => 'B'])['categoriaAjustada']);
    }

    public function test_etapas_por_situacao(): void
    {
        $this->assertSame(['Exame médico', 'Documentos', 'Próximo passo'], $this->titulos(['situacao' => 'renovacao', 'categoria' => 'B']));
        $this->assertSame(['Exame médico', 'Exame psicotécnico', 'Documentos', 'Próximo passo'], $this->titulos(['situacao' => 'primeira', 'categoria' => 'B']));
        $this->assertSame(['Exame médico', 'Exame psicotécnico (pode ser exigido)', 'Documentos', 'Próximo passo'], $this->titulos(['situacao' => 'adicao', 'categoria' => 'A']));
        $this->assertSame(['Exame médico', 'Exame psicotécnico (pode ser exigido)', 'Exame toxicológico', 'Documentos', 'Próximo passo'], $this->titulos(['situacao' => 'mudanca', 'categoria' => 'D']));
        $this->assertSame(['Exame médico', 'Exame psicotécnico', 'Exame toxicológico', 'Documentos', 'Próximo passo'], $this->titulos(['situacao' => 'renovacao', 'categoria' => 'C', 'remunerada' => '1']));
    }

    public function test_erros_da_data_de_nascimento(): void
    {
        $casos = [
            '' => '',
            '1990-05-10' => '',
            '2026-02-31' => 'Data inválida.',
            'abc' => 'Data inválida.',
            '2027-01-01' => 'A data não pode estar no futuro.',
            '1900-01-01' => 'Confira o ano de nascimento.',
            '2010-01-01' => 'É preciso ter pelo menos 18 anos para dirigir.',
        ];

        foreach ($casos as $data => $esperado) {
            $this->assertSame($esperado, SimuladorCnh::erroNascimento($data, $this->hoje), "data {$data}");
        }
    }

    public function test_idade_respeita_o_aniversario(): void
    {
        $this->assertSame(36, SimuladorCnh::idade('1990-11-30', $this->hoje));   // faz aniversário hoje
        $this->assertSame(35, SimuladorCnh::idade('1990-12-01', $this->hoje));   // amanhã
    }

    public function test_validade_conforme_a_idade(): void
    {
        $this->assertSame(10, SimuladorCnh::anosDeValidade(49));
        $this->assertSame(5, SimuladorCnh::anosDeValidade(50));
        $this->assertSame(5, SimuladorCnh::anosDeValidade(69));
        $this->assertSame(3, SimuladorCnh::anosDeValidade(70));

        $roteiro = SimuladorCnh::roteiro(SimuladorCnh::respostas(['nascimento' => '1970-06-15']), $this->hoje);
        $this->assertSame('5 anos', $roteiro['validade']['titulo']);
        $this->assertSame('Com 56 anos, a nova CNH deve valer até novembro de 2031 (se o exame for feito hoje).', $roteiro['validade']['texto']);
    }

    public function test_primeira_habilitacao_recebe_ppd(): void
    {
        $roteiro = SimuladorCnh::roteiro(SimuladorCnh::respostas(['situacao' => 'primeira', 'nascimento' => '2000-01-01']), $this->hoje);

        $this->assertSame('Permissão para Dirigir', $roteiro['validade']['titulo']);
    }

    public function test_aviso_de_idade_minima_para_d_e_e(): void
    {
        $jovem = SimuladorCnh::roteiro(SimuladorCnh::respostas(['situacao' => 'mudanca', 'categoria' => 'D', 'nascimento' => '2006-01-01']), $this->hoje);
        $this->assertSame('Atenção: as categorias D e E exigem idade mínima de 21 anos.', $jovem['avisoIdade']);

        $adulto = SimuladorCnh::roteiro(SimuladorCnh::respostas(['situacao' => 'mudanca', 'categoria' => 'D', 'nascimento' => '1990-01-01']), $this->hoje);
        $this->assertNull($adulto['avisoIdade']);
    }

    public function test_link_de_agendar_leva_o_roteiro_para_o_contato(): void
    {
        $roteiro = SimuladorCnh::roteiro(SimuladorCnh::respostas(['situacao' => 'mudanca', 'categoria' => 'E', 'remunerada' => '1']), $this->hoje);

        $this->assertSame(route('contato', [
            'assunto' => 'Adição ou mudança de categoria',
            'mensagem' => 'Olá! Fiz a simulação no site: Mudança de categoria, categoria E, com atividade remunerada. Gostaria de agendar.',
        ]), $roteiro['linkAgendar']);
    }
}
