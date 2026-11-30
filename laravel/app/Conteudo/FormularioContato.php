<?php

namespace App\Conteudo;

use App\Http\Controllers\ContatoPaginaController;
use App\Models\Contato;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Formulário de contato: validação e montagem da mensagem (antes no
 * contato.js). Nada é gravado: o servidor só confere os campos e devolve
 * o link do WhatsApp ou do e-mail com a mensagem pronta.
 */
final class FormularioContato
{
    /** Assuntos que não pedem data de preferência para o exame. */
    public const ASSUNTOS_SEM_DATA = ['Dúvidas', 'Outro'];

    public const MAXIMO_MENSAGEM = 500;

    /**
     * Valida os campos com as mesmas regras e mensagens do contato.js.
     *
     * @return array{dados: array<string, string>, erros: array<string, string>}
     */
    public static function validar(array $entrada, CarbonInterface $hoje): array
    {
        $dados = [
            'nome' => self::limpar((string) ($entrada['nome'] ?? '')),
            'email' => trim((string) ($entrada['email'] ?? '')),
            'telefone' => trim((string) ($entrada['telefone'] ?? '')),
            'assunto' => (string) ($entrada['assunto'] ?? ''),
            'dataPreferida' => (string) ($entrada['dataPreferida'] ?? ''),
            'mensagem' => mb_substr(self::limpar((string) ($entrada['mensagem'] ?? ''), permitirQuebra: true), 0, self::MAXIMO_MENSAGEM),
            'canal' => ($entrada['canal'] ?? '') === 'email' ? 'email' : 'whatsapp',
        ];

        if (! self::precisaData($dados['assunto'])) {
            $dados['dataPreferida'] = '';
        }

        $erros = array_filter([
            'nome' => self::erroNome($dados['nome']),
            'email' => self::erroEmail($dados['email']),
            'telefone' => self::erroTelefone($dados['telefone']),
            'assunto' => array_key_exists($dados['assunto'], ContatoPaginaController::ASSUNTOS) ? '' : 'Selecione um assunto.',
            'dataPreferida' => self::erroData($dados['assunto'], $dados['dataPreferida'], $hoje),
            'mensagem' => mb_strlen($dados['mensagem']) < 10 ? 'A mensagem deve ter pelo menos 10 caracteres.' : '',
            'aceite' => empty($entrada['aceite']) ? 'É necessário aceitar a Política de Privacidade.' : '',
        ]);

        return ['dados' => $dados, 'erros' => $erros];
    }

    public static function precisaData(string $assunto): bool
    {
        return $assunto !== '' && ! in_array($assunto, self::ASSUNTOS_SEM_DATA, true);
    }

    /** Remove caracteres de controle invisíveis digitados ou colados. */
    public static function limpar(string $texto, bool $permitirQuebra = false): string
    {
        $padrao = $permitirQuebra ? '/[\x00-\x09\x0B-\x1F\x7F]/u' : '/[\x00-\x1F\x7F]/u';

        return trim(preg_replace($padrao, ' ', $texto) ?? '');
    }

    private static function erroNome(string $nome): string
    {
        return match (true) {
            $nome === '' => 'Informe seu nome.',
            ! preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ' -]+$/u", $nome) => 'Use apenas letras no nome.',
            count(preg_split('/\s+/', $nome)) < 2 => 'Informe nome e sobrenome.',
            default => '',
        };
    }

    private static function erroEmail(string $email): string
    {
        return match (true) {
            $email === '' => 'Informe seu e-mail.',
            ! preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', $email) => 'Digite um e-mail válido (ex.: nome@email.com).',
            default => '',
        };
    }

    private static function erroTelefone(string $telefone): string
    {
        $numeros = preg_replace('/\D/', '', $telefone);

        return match (true) {
            $numeros === '' => 'Informe seu telefone.',
            strlen($numeros) < 10 => 'Informe o DDD e o número.',
            strlen($numeros) > 11 => 'Informe só o DDD e o número.',
            (int) substr($numeros, 0, 2) < 11 => 'DDD inválido.',
            strlen($numeros) === 11 && $numeros[2] !== '9' => 'Celular deve começar com 9 após o DDD.',
            default => '',
        };
    }

    private static function erroData(string $assunto, string $valor, CarbonInterface $hoje): string
    {
        if (! self::precisaData($assunto)) {
            return '';
        }
        if ($valor === '') {
            return 'Escolha uma data de preferência.';
        }

        $data = preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor) ? Carbon::createFromFormat('!Y-m-d', $valor, config('app.timezone')) : null;

        return match (true) {
            ! $data || $data->format('Y-m-d') !== $valor => 'Data inválida.',
            $data->lt($hoje->copy()->startOfDay()) => 'A data não pode estar no passado.',
            ! $data->isWeekday() => 'Atendemos apenas de segunda a sexta.',
            default => '',
        };
    }

    /** Texto enviado à clínica (o mesmo que o contato.js montava). */
    public static function mensagem(array $dados): string
    {
        $linhas = [
            'Olá! Vim pelo site da Clinitran e gostaria de atendimento.',
            '',
            "Nome: {$dados['nome']}",
            "E-mail: {$dados['email']}",
            'Telefone: '.self::telefoneFormatado($dados['telefone']),
            "Assunto: {$dados['assunto']}",
        ];

        if ($dados['dataPreferida'] !== '') {
            $linhas[] = 'Data de preferência: '.Carbon::parse($dados['dataPreferida'])->format('d/m/Y');
        }

        $linhas[] = '';
        $linhas[] = "Mensagem: {$dados['mensagem']}";

        return implode("\n", $linhas);
    }

    public static function telefoneFormatado(string $telefone): string
    {
        return Contato::formatarTelefone(preg_replace('/\D/', '', $telefone));
    }

    /** Link do WhatsApp ou do e-mail da clínica, com a mensagem pronta. */
    public static function link(array $dados, Contato $contato): string
    {
        $texto = self::mensagem($dados);

        if ($dados['canal'] === 'email') {
            return 'mailto:'.$contato->email
                .'?subject='.rawurlencode("Contato pelo site - {$dados['assunto']}")
                .'&body='.rawurlencode($texto);
        }

        return 'https://wa.me/55'.$contato->whatsapp.'?text='.rawurlencode($texto);
    }
}
