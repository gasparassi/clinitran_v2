<?php

namespace App\Providers;

use App\Conteudo\Markdown;
use App\Models\Contato;
use App\Models\Texto;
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

        View::composer('paginas.*', fn (ViewInstance $view) => $view->with([
            'contato' => Contato::atual(),
            'tg' => Texto::daPagina('global'),
        ]));
    }
}
