<?php

namespace App\Conteudo;

use App\Models\Servico;
use Illuminate\Support\Facades\DB;

/**
 * Serviços originais (os mesmos de js/dados.js do site estático).
 *
 * Os IDs são mantidos porque links como servicos?servico=2 dependem deles.
 */
final class ServicosPadrao
{
    public const SERVICOS = [
        [
            'id' => 1,
            'titulo' => 'Exame médico',
            'categoria' => 'exames',
            'assunto' => 'Renovação',
            'icone' => 'bi-eye',
            'destaque' => true,
            'resumo' => 'Avaliação da visão e da saúde para dirigir com segurança.',
            'descricao' => 'Exame de aptidão física e mental exigido pelo Detran-ES. A visão é a parte mais importante: se você usa óculos ou lentes de contato, leve-os no dia.',
            'itens' => ['Acuidade visual, campo visual e visão de cores', 'Medida da pressão arterial', 'Avaliação de coordenação e reflexos', 'Avaliação auditiva para motoristas profissionais'],
            'publico' => 'todos os motoristas, de A a E',
        ],
        [
            'id' => 2,
            'titulo' => 'Exame psicotécnico',
            'categoria' => 'exames',
            'assunto' => 'Primeira habilitação',
            'icone' => 'bi-clipboard2-check',
            'destaque' => true,
            'resumo' => 'Avaliação psicológica exigida para dirigir.',
            'descricao' => 'Avaliação psicológica feita por profissional do trânsito. É obrigatória na primeira habilitação e para quem exerce atividade remunerada ao volante.',
            'itens' => ['Testes de atenção', 'Testes de memória e raciocínio', 'Entrevista com o(a) psicólogo(a)'],
            'publico' => 'primeira habilitação e motoristas profissionais',
        ],
        [
            'id' => 3,
            'titulo' => 'Renovação da CNH',
            'categoria' => 'habilitacao',
            'assunto' => 'Renovação',
            'icone' => 'bi-arrow-repeat',
            'destaque' => true,
            'resumo' => 'Renovação para todas as categorias: A, B, C, D e E.',
            'descricao' => 'Fazemos os exames necessários para renovar a sua carteira, de moto a carreta, mesmo que ela já esteja vencida.',
            'itens' => ['Exame médico completo', 'Exame psicotécnico, quando exigido', 'Orientação sobre os próximos passos no Detran-ES'],
            'publico' => 'motoristas de todas as categorias',
        ],
        [
            'id' => 4,
            'titulo' => 'Primeira habilitação',
            'categoria' => 'habilitacao',
            'assunto' => 'Primeira habilitação',
            'icone' => 'bi-person-vcard',
            'destaque' => false,
            'resumo' => 'Os exames do início do processo para tirar a sua CNH.',
            'descricao' => 'Antes das aulas, o futuro motorista precisa ser aprovado nos exames médico e psicotécnico. Explicamos cada etapa.',
            'itens' => ['Exame médico', 'Exame psicotécnico', 'Orientação sobre as etapas seguintes'],
            'publico' => 'quem vai tirar a primeira CNH',
        ],
        [
            'id' => 5,
            'titulo' => 'Adição e mudança de categoria',
            'categoria' => 'habilitacao',
            'assunto' => 'Adição ou mudança de categoria',
            'icone' => 'bi-truck',
            'destaque' => false,
            'resumo' => 'Para quem quer pilotar moto ou dirigir caminhão, ônibus e carreta.',
            'descricao' => 'Exames para incluir uma categoria na sua CNH (por exemplo, de B para AB) ou mudar para uma categoria profissional (C, D ou E).',
            'itens' => ['Exame médico', 'Exame psicotécnico, quando exigido', 'Orientação sobre o exame toxicológico (C, D e E)'],
            'publico' => 'motoristas que querem uma nova categoria',
        ],
        [
            'id' => 6,
            'titulo' => 'Orientação completa',
            'categoria' => 'orientacao',
            'assunto' => 'Dúvidas',
            'icone' => 'bi-info-circle',
            'destaque' => false,
            'resumo' => 'Ajudamos em todo o processo, até com a carteira vencida.',
            'descricao' => 'Nossa equipe explica o passo a passo e o que levar no dia, para você não perder a viagem. Confirme sempre as exigências atuais no site do Detran-ES.',
            'itens' => ['O que fazer com a CNH vencida', 'Documentos necessários', 'Exame toxicológico para C, D e E'],
            'publico' => 'qualquer motorista com dúvidas',
        ],
    ];

    /** Apaga os serviços atuais e recria os originais, com os IDs originais. */
    public static function restaurar(): void
    {
        DB::transaction(function () {
            Servico::query()->delete();

            foreach (self::SERVICOS as $ordem => $servico) {
                Servico::forceCreate([...$servico, 'ativo' => true, 'ordem' => $ordem + 1]);
            }
        });
    }
}
