<?php

namespace Database\Seeders;

use App\Conteudo\TextosPadrao;
use App\Models\Texto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Cria os textos editáveis a partir de App\Conteudo\TextosPadrao.
 *
 * Pode rodar várias vezes: cria só os textos que faltam e atualiza seção,
 * rótulo, tipo e ordem, mas nunca o valor que o cliente escreveu.
 * Textos que deixaram de existir no código (ex.: o botão do antigo modal
 * de privacidade) são apagados, para não ficarem órfãos no painel.
 */
class TextoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_keys(TextosPadrao::PAGINAS) as $pagina) {
            foreach (TextosPadrao::da($pagina) as $chave => $definicao) {
                $texto = Texto::firstOrNew(['pagina' => $pagina, 'chave' => $chave]);

                $texto->fill([
                    'secao' => $definicao['secao'],
                    'rotulo' => $definicao['rotulo'],
                    'tipo' => $definicao['tipo'],
                    'ordem' => $definicao['ordem'],
                ]);

                if (! $texto->exists) {
                    $texto->valor = $definicao['valor'];
                }

                $texto->save();
            }

            Texto::where('pagina', $pagina)
                ->whereNotIn('chave', array_keys(TextosPadrao::PAGINAS[$pagina]))
                ->delete();

            // O DatabaseSeeder desliga os eventos dos models, então limpamos o cache aqui.
            Cache::forget(Texto::chaveCache($pagina));
        }
    }
}
