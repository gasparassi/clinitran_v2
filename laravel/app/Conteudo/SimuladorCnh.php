<?php

namespace App\Conteudo;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Regras do simulador "Qual exame eu preciso?" (antes no simulador.js).
 *
 * Não são editáveis no painel: mudam só com a legislação (CTB, art. 147).
 */
final class SimuladorCnh
{
    /** Categorias que fazem sentido em cada situação. */
    public const CATEGORIAS_PERMITIDAS = [
        'renovacao' => ['A', 'B', 'C', 'D', 'E'],
        'primeira' => ['A', 'B'],
        'adicao' => ['A', 'B'],
        'mudanca' => ['C', 'D', 'E'],
    ];

    public const DICAS_CATEGORIA = [
        'A' => 'Categoria A: motos, motonetas e triciclos.',
        'B' => 'Categoria B: carros de passeio e utilitários pequenos.',
        'C' => 'Categoria C: caminhões. É preciso ter a categoria B.',
        'D' => 'Categoria D: ônibus e vans. É preciso ter 21 anos ou mais.',
        'E' => 'Categoria E: carretas e veículos com reboque. É preciso ter 21 anos ou mais.',
    ];

    public const NOMES_SITUACAO = [
        'renovacao' => 'Renovação da CNH',
        'primeira' => 'Primeira habilitação',
        'adicao' => 'Adição de categoria',
        'mudanca' => 'Mudança de categoria',
    ];

    /** Assunto do formulário de contato para cada situação. */
    public const ASSUNTO_POR_SITUACAO = [
        'renovacao' => 'Renovação',
        'primeira' => 'Primeira habilitação',
        'adicao' => 'Adição ou mudança de categoria',
        'mudanca' => 'Adição ou mudança de categoria',
    ];

    /**
     * Lê e corrige as respostas: valores fora das listas voltam ao padrão
     * (renovação, categoria B) e a categoria é ajustada à situação.
     *
     * @return array{situacao: string, categoria: string, nascimento: string, remunerada: bool, categoriaAjustada: bool}
     */
    public static function respostas(array $entrada): array
    {
        $situacao = array_key_exists($entrada['situacao'] ?? '', self::CATEGORIAS_PERMITIDAS) ? $entrada['situacao'] : 'renovacao';
        $permitidas = self::CATEGORIAS_PERMITIDAS[$situacao];
        $pedida = in_array($entrada['categoria'] ?? '', ['A', 'B', 'C', 'D', 'E'], true) ? $entrada['categoria'] : 'B';
        $categoria = in_array($pedida, $permitidas, true) ? $pedida : $permitidas[0];

        return [
            'situacao' => $situacao,
            'categoria' => $categoria,
            'nascimento' => is_string($entrada['nascimento'] ?? null) ? substr($entrada['nascimento'], 0, 10) : '',
            'remunerada' => ! empty($entrada['remunerada']),
            'categoriaAjustada' => isset($entrada['categoria']) && $pedida !== $categoria,
        ];
    }

    /** Idade completa em anos, ou null se a data for inválida. */
    public static function idade(string $nascimento, CarbonInterface $hoje): ?int
    {
        $data = self::data($nascimento);

        return $data ? (int) $data->diffInYears($hoje->copy()->startOfDay(), absolute: false) : null;
    }

    /** '' se a data estiver correta, ou o texto do erro (mesmas regras do JS). */
    public static function erroNascimento(string $nascimento, CarbonInterface $hoje): string
    {
        if ($nascimento === '') {
            return '';
        }

        $data = self::data($nascimento);
        if (! $data) {
            return 'Data inválida.';
        }
        if ($data->gt($hoje->copy()->startOfDay())) {
            return 'A data não pode estar no futuro.';
        }

        $idade = self::idade($nascimento, $hoje);
        if ($idade > 110) {
            return 'Confira o ano de nascimento.';
        }
        if ($idade < 18) {
            return 'É preciso ter pelo menos 18 anos para dirigir.';
        }

        return '';
    }

    /** Validade da CNH conforme a idade (CTB, art. 147). */
    public static function anosDeValidade(int $idade): int
    {
        return match (true) {
            $idade < 50 => 10,
            $idade < 70 => 5,
            default => 3,
        };
    }

    /**
     * Roteiro completo para as respostas.
     *
     * @return array{etapas: list<array{icone: string, titulo: string, detalhe: string, opcional: bool}>, avisoIdade: ?string, validade: array{titulo: string, texto: string}, erroNascimento: string, linkAgendar: string}
     */
    public static function roteiro(array $r, CarbonInterface $hoje): array
    {
        $erro = self::erroNascimento($r['nascimento'], $hoje);
        $profissional = in_array($r['categoria'], ['C', 'D', 'E'], true);
        $primeira = $r['situacao'] === 'primeira';

        $etapas = [self::etapa('bi-eye', 'Exame médico',
            'Visão, pressão arterial, coordenação e reflexos. Leve seus óculos ou lentes, se usar.')];

        if ($primeira || $r['remunerada']) {
            $etapas[] = self::etapa('bi-clipboard2-check', 'Exame psicotécnico',
                $primeira ? 'Obrigatório na primeira habilitação.' : 'Obrigatório para quem exerce atividade remunerada.');
        } elseif (in_array($r['situacao'], ['adicao', 'mudanca'], true)) {
            $etapas[] = self::etapa('bi-clipboard2-check', 'Exame psicotécnico (pode ser exigido)',
                'Confirmamos no atendimento se ele é necessário no seu caso.', opcional: true);
        }

        if ($profissional) {
            $etapas[] = self::etapa('bi-droplet-half', 'Exame toxicológico',
                'Exigido para C, D e E. É feito em laboratório credenciado e nós orientamos você.', opcional: true);
        }

        $etapas[] = self::etapa('bi-folder2-open', 'Documentos', $primeira
            ? 'Documento oficial com foto, CPF e comprovante de residência.'
            : 'Documento oficial com foto, CPF, comprovante de residência e a CNH atual.');

        $etapas[] = self::etapa('bi-flag', 'Próximo passo', $primeira
            ? 'Aulas teóricas e práticas na autoescola e provas do Detran-ES.'
            : 'Concluir o processo no Detran-ES, com o resultado dos exames.');

        $temIdade = $r['nascimento'] !== '' && $erro === '';
        $idade = $temIdade ? self::idade($r['nascimento'], $hoje) : null;

        $avisoIdade = $temIdade && in_array($r['categoria'], ['D', 'E'], true) && $idade < 21
            ? 'Atenção: as categorias D e E exigem idade mínima de 21 anos.'
            : null;

        if ($primeira) {
            $validade = ['titulo' => 'Permissão para Dirigir', 'texto' => 'Na primeira habilitação você recebe a PPD, válida por 1 ano.'];
        } elseif (! $temIdade) {
            $validade = ['titulo' => 'Validade da CNH', 'texto' => 'Informe a data de nascimento para calcular.'];
        } else {
            $anos = self::anosDeValidade($idade);
            $mesAno = $hoje->copy()->addYears($anos)->locale('pt_BR')->translatedFormat('F \d\e Y');
            $validade = ['titulo' => "{$anos} anos", 'texto' => "Com {$idade} anos, a nova CNH deve valer até {$mesAno} (se o exame for feito hoje)."];
        }

        $extra = $r['remunerada'] ? ', com atividade remunerada' : '';

        return [
            'etapas' => $etapas,
            'avisoIdade' => $avisoIdade,
            'validade' => $validade,
            'erroNascimento' => $erro,
            'linkAgendar' => route('contato', [
                'assunto' => self::ASSUNTO_POR_SITUACAO[$r['situacao']],
                'mensagem' => 'Olá! Fiz a simulação no site: '.self::NOMES_SITUACAO[$r['situacao']].", categoria {$r['categoria']}{$extra}. Gostaria de agendar.",
            ]),
        ];
    }

    private static function etapa(string $icone, string $titulo, string $detalhe, bool $opcional = false): array
    {
        return compact('icone', 'titulo', 'detalhe', 'opcional');
    }

    private static function data(string $valor): ?Carbon
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            return null;
        }

        $data = Carbon::createFromFormat('!Y-m-d', $valor, config('app.timezone'));

        // Rejeita datas que o PHP "corrige" (ex.: 2026-02-31 viraria março).
        return $data && $data->format('Y-m-d') === $valor ? $data : null;
    }
}
