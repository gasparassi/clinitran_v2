<?php

namespace App\Conteudo;

use App\Models\Duvida;
use Illuminate\Support\Facades\DB;

/**
 * Perguntas frequentes originais (as mesmas do site estático).
 * O link do simulador era "simulador.html"; /paginas/simulador.html também
 * funciona, porque redireciona para /simulador.
 * As respostas são Markdown.
 */
final class DuvidasPadrao
{
    public const DUVIDAS = [
        [
            'pergunta' => 'O que devo levar no dia do exame?',
            'resposta' => 'Documento oficial com foto, CPF e a CNH atual (se já tiver). Se usa óculos ou lentes de contato, leve-os: eles fazem parte do exame de visão.',
        ],
        [
            'pergunta' => 'Minha CNH está vencida. Ainda posso renovar?',
            'resposta' => 'Sim. Fazemos os exames normalmente e explicamos os próximos passos no Detran-ES. Lembre-se de que não é permitido dirigir com a carteira vencida há mais de 30 dias.',
        ],
        [
            'pergunta' => 'Quem precisa fazer o exame psicotécnico?',
            'resposta' => 'É obrigatório na primeira habilitação e para quem exerce atividade remunerada ao volante. Nos demais casos, confirmamos no atendimento se ele é necessário.',
        ],
        [
            'pergunta' => 'Qual é a validade da CNH depois da renovação?',
            'resposta' => 'Depende da idade: em geral, 10 anos para quem tem menos de 50 anos, 5 anos dos 50 aos 69 e 3 anos a partir dos 70. Use o [simulador](/simulador) para calcular a sua.',
        ],
        [
            'pergunta' => 'Quanto tempo leva o atendimento?',
            'resposta' => 'O exame médico costuma ser rápido. Quando também há exame psicotécnico, reserve um pouco mais de tempo. Agendando antes, você evita espera.',
        ],
        [
            'pergunta' => 'Vocês fazem o exame toxicológico?',
            'resposta' => 'O toxicológico, exigido nas categorias C, D e E, é feito em laboratório credenciado. Nós orientamos você sobre como e quando fazê-lo.',
        ],
    ];

    /** Apaga as perguntas atuais e recria as originais. */
    public static function restaurar(): void
    {
        DB::transaction(function () {
            Duvida::query()->delete();

            foreach (self::DUVIDAS as $ordem => $duvida) {
                Duvida::create([...$duvida, 'ativo' => true, 'ordem' => $ordem + 1]);
            }
        });
    }
}
