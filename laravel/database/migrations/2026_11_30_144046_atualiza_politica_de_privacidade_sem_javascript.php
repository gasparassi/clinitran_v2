<?php

use App\Models\Texto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Sem JavaScript, o formulário de contato passa pelo servidor e o site usa
 * cookies de tema, animação e sessão. Dois trechos da política de privacidade
 * original deixaram de ser verdade; esta migration troca só esses trechos, e
 * só se ainda estiverem com o texto original (não mexe em texto reescrito).
 */
return new class extends Migration
{
    private const TROCAS = [
        'Este site **não grava nem envia** os seus dados para servidores. Ao confirmar, a mensagem é aberta no seu WhatsApp ou no seu aplicativo de e-mail, e **você decide** se quer enviá-la à clínica.'
            => 'Este site **não grava** os seus dados. Ao enviar o formulário, eles passam pelo nosso servidor só para conferir os campos e montar a mensagem; depois ela é aberta no seu WhatsApp ou no seu aplicativo de e-mail, e **você decide** se quer enviá-la à clínica.',
        'O site guarda no seu navegador somente a sua preferência de tema (claro ou escuro). Não usamos cookies de rastreamento.'
            => 'O site usa cookies apenas para lembrar as suas escolhas de tema (claro ou escuro) e de animação, e um cookie técnico de sessão, necessário para o funcionamento das páginas. Não usamos cookies de rastreamento.',
    ];

    public function up(): void
    {
        $this->trocar(self::TROCAS);
    }

    public function down(): void
    {
        $this->trocar(array_flip(self::TROCAS));
    }

    private function trocar(array $trocas): void
    {
        $linha = DB::table('textos')->where('pagina', 'global')->where('chave', 'privacidade.texto')->first();

        if (! $linha) {
            return;
        }

        $novo = strtr($linha->valor, $trocas);

        if ($novo !== $linha->valor) {
            DB::table('textos')->where('id', $linha->id)->update(['valor' => $novo, 'updated_at' => now()]);
            Cache::forget(Texto::chaveCache('global'));
        }
    }
};
