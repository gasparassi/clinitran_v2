@props(['ativo' => null])

@php
  // Enquanto as páginas internas não forem migradas para Blade, os links
  // apontam para as cópias estáticas em public/paginas/.
  $links = [
      'inicio'    => ['rotulo' => 'Início',    'url' => route('inicio')],
      'servicos'  => ['rotulo' => 'Serviços',  'url' => url('paginas/servicos.html')],
      'simulador' => ['rotulo' => 'Simulador', 'url' => url('paginas/simulador.html')],
      'sobre'     => ['rotulo' => 'Sobre nós', 'url' => url('paginas/sobre.html')],
      'duvidas'   => ['rotulo' => 'Dúvidas',   'url' => url('paginas/duvidas.html')],
      'contato'   => ['rotulo' => 'Contato',   'url' => url('paginas/contato.html')],
  ];
@endphp

<header>
  <nav id="menu" class="navbar navbar-expand-lg fixed-top navbar-vidro" aria-label="Menu principal">
    <div class="container">
      <div class="navbar-capsula">
        <a class="navbar-brand" href="{{ route('inicio') }}">
          <img src="{{ asset('imagens/logo-icone.svg') }}" alt="" width="42" height="42">
          <span class="marca">
            <span class="marca-nome">{{ $tg['marca.nome'] }}</span>
            <span class="marca-slogan">{{ $tg['marca.slogan'] }}</span>
          </span>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-last">
          <a class="btn btn-marca d-none d-xl-inline-flex" href="{{ $links['contato']['url'] }}">
            <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> {{ $tg['menu.botao'] }}
          </a>
          <button type="button" class="btn-icone" id="btnTema" aria-label="Ativar tema escuro" title="Alternar tema claro/escuro">
            <i class="bi bi-moon-stars" aria-hidden="true"></i>
          </button>
          <button class="navbar-toggler btn-icone" type="button" data-bs-toggle="collapse" data-bs-target="#menuLinks"
                  aria-controls="menuLinks" aria-expanded="false" aria-label="Abrir menu">
            <i class="bi bi-list" aria-hidden="true"></i>
          </button>
        </div>

        <div class="collapse navbar-collapse" id="menuLinks">
          <ul class="navbar-nav mx-lg-auto">
            @foreach ($links as $chave => $link)
              <li class="nav-item">
                <a @class(['nav-link', 'active' => $ativo === $chave])
                   @if ($ativo === $chave) aria-current="page" @endif
                   href="{{ $link['url'] }}">{{ $link['rotulo'] }}</a>
              </li>
            @endforeach
          </ul>
          <a class="btn btn-marca d-lg-none w-100 mt-2" href="{{ $links['contato']['url'] }}">
            <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> {{ $tg['menu.botao_celular'] }}
          </a>
        </div>
      </div>
    </div>
  </nav>
</header>
