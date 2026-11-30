<?php

namespace App\Http\Controllers;

use App\Conteudo\FormularioContato;
use App\Models\Contato;
use App\Models\Texto;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;

/**
 * Página de contato e agendamento, sem JavaScript.
 *
 * O formulário é enviado ao servidor (POST), que confere os campos e mostra
 * o botão para abrir o WhatsApp ou o e-mail com a mensagem pronta. A resposta
 * é montada direto, sem redirecionar: assim nada do que o visitante digitou
 * fica guardado na sessão.
 */
class ContatoPaginaController extends Controller
{
    /**
     * Opções do campo "Assunto". Os valores são usados pelos links das
     * páginas de serviços e do simulador (?assunto=Renovação).
     */
    public const ASSUNTOS = [
        'Renovação' => 'Renovação da CNH',
        'Primeira habilitação' => 'Primeira habilitação',
        'Adição ou mudança de categoria' => 'Adição ou mudança de categoria',
        'Dúvidas' => 'Dúvidas sobre o processo',
        'Outro' => 'Outro assunto',
    ];

    /** Página normal. Aceita ?assunto=...&mensagem=... (vindo de serviços e do simulador) e ?mapa=1. */
    public function index(Request $request): View
    {
        $assunto = (string) $request->query('assunto', '');
        $mensagem = (string) $request->query('mensagem', '');

        $valores = [
            // O assunto só é aceito se for uma das opções da lista.
            'assunto' => array_key_exists($assunto, self::ASSUNTOS) ? $assunto : '',
            'mensagem' => mb_substr(FormularioContato::limpar($mensagem, permitirQuebra: true), 0, FormularioContato::MAXIMO_MENSAGEM),
        ];

        return $this->pagina($request, $valores, preenchido: $valores['assunto'] !== '' || $valores['mensagem'] !== '');
    }

    /** Envio do formulário. */
    public function enviar(Request $request): View
    {
        // Armadilha para robôs (honeypot): preenchido, finge que deu certo e não faz nada.
        if (filled($request->input('empresaSite'))) {
            return $this->pagina($request, [], envio: ['robo' => true]);
        }

        $resultado = FormularioContato::validar($request->all(), now());

        if ($resultado['erros'] !== []) {
            $erros = (new ViewErrorBag)->put('default', new MessageBag($resultado['erros']));

            return $this->pagina($request, [...$resultado['dados'], 'aceite' => filled($request->input('aceite'))], erros: $erros);
        }

        $dados = $resultado['dados'];

        return $this->pagina($request, [], envio: [
            'robo' => false,
            'primeiroNome' => explode(' ', $dados['nome'])[0],
            'canal' => $dados['canal'],
            'assunto' => $dados['assunto'],
            'telefone' => FormularioContato::telefoneFormatado($dados['telefone']),
            'dataPreferida' => $dados['dataPreferida'] !== '' ? date('d/m/Y', strtotime($dados['dataPreferida'])) : '',
            'link' => FormularioContato::link($dados, Contato::atual()),
        ]);
    }

    private function pagina(Request $request, array $valores, bool $preenchido = false, ?ViewErrorBag $erros = null, ?array $envio = null): View
    {
        return view('paginas.contato', [
            'paginaAtiva' => 'contato',
            'classeBody' => 'pagina-interna',
            't' => Texto::daPagina('contato'),
            'assuntos' => self::ASSUNTOS,
            'v' => $valores,
            'preenchido' => $preenchido,
            'envio' => $envio,
            'mostrarMapa' => $request->boolean('mapa'),
            'hoje' => now()->format('Y-m-d'),
            'errors' => $erros ?? new ViewErrorBag,
        ]);
    }
}
