<?php

namespace App\Providers;

use App\Conteudo\Markdown;
use App\Models\Contato;
use App\Models\Texto;
use App\Support\Preferencias;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Partes comuns do site (menu, rodapé e política de privacidade)
        // recebem os textos globais ($tg) e os dados de contato ($contato).
        View::composer([
            'components.site.menu',
            'components.site.rodape',
            'components.site.modal-privacidade',
        ], function (ViewInstance $view) {
            $contato = Contato::atual();
            $tg = Texto::daPagina('global');

            $view->with([
                'tg' => $tg,
                'contato' => $contato,
                'privacidadeHtml' => Markdown::paraHtml($tg['privacidade.texto'], $contato),
            ]);
        });

        View::composer('paginas.*', function (ViewInstance $view) {
            $contato = Contato::atual();

            $view->with([
                'contato' => $contato,
                'tg' => Texto::daPagina('global'),
                'status' => $contato->statusAtendimento(now()),
            ]);
        });

        // Tema e animação escolhidos pelo visitante (cookies).
        View::composer(['layouts.site', 'components.site.menu', 'paginas.inicio'], fn (ViewInstance $view) => $view->with([
            'tema' => Preferencias::tema(request()),
            'animacaoPausada' => Preferencias::animacaoPausada(request()),
        ]));
    }
}
