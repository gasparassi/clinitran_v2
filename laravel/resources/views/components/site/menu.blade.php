@props(['ativo' => null])

@php
  // Páginas do site (todas em Blade). A chave é o $paginaAtiva de cada controller.
  $links = [
      'inicio'    => ['rotulo' => 'Início',    'url' => route('inicio')],
      'servicos'  => ['rotulo' => 'Serviços',  'url' => route('servicos')],
      'simulador' => ['rotulo' => 'Simulador', 'url' => route('simulador')],
      'sobre'     => ['rotulo' => 'Sobre nós', 'url' => route('sobre')],
      'duvidas'   => ['rotulo' => 'Dúvidas',   'url' => route('duvidas')],
      'contato'   => ['rotulo' => 'Contato',   'url' => route('contato')],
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
          {{-- Link comum: grava o tema em cookie e volta para esta página --}}
          <a class="btn-icone" id="btnTema" href="{{ route('preferencias.tema', ['voltar' => request()->getRequestUri()]) }}"
             aria-label="{{ $tema === 'dark' ? 'Ativar tema claro' : 'Ativar tema escuro' }}" title="Alternar tema claro/escuro">
            <i class="bi {{ $tema === 'dark' ? 'bi-sun' : 'bi-moon-stars' }}" aria-hidden="true"></i>
          </a>
          {{-- Menu do celular sem JavaScript: o checkbox abre/fecha a lista (CSS :has) --}}
          <input type="checkbox" id="menuAlternar" class="menu-alternar" aria-controls="menuLinks" aria-label="Abrir menu">
          <label for="menuAlternar" class="navbar-toggler btn-icone" aria-hidden="true">
            <i class="bi bi-list" aria-hidden="true"></i>
          </label>
        </div>

        <div class="navbar-collapse" id="menuLinks">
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
