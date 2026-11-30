<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="{{ $tema }}"@if ($animacaoPausada) class="animacao-pausada"@endif>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{--
    Content Security Policy: o site não usa JavaScript, então nenhum script é
    permitido (script-src 'none'). Estilos só do próprio site, sem inline; por
    isso as cores dinâmicas vêm de um arquivo CSS gerado pelo Laravel
    (/css/tema.css). Formulários só podem ser enviados para o próprio site.
  --}}
  <meta http-equiv="Content-Security-Policy"
        content="default-src 'none'; script-src 'none'; style-src 'self'; font-src 'self'; img-src 'self' data:; media-src 'self'; connect-src 'none'; frame-src https://www.google.com; manifest-src 'self'; base-uri 'none'; form-action 'self'; upgrade-insecure-requests">
  <meta name="referrer" content="strict-origin-when-cross-origin">

  <title>@yield('titulo')</title>
  <meta name="description" content="@yield('descricao')">
  <meta name="author" content="Elias Eder Gasparassi">
  <meta name="theme-color" content="#2B2F36">

  {{-- Compartilhamento em redes sociais --}}
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="@yield('titulo')">
  <meta property="og:description" content="@yield('descricao')">

  <link rel="icon" type="image/svg+xml" href="{{ asset('imagens/logo-icone.svg') }}">

  {{-- Bibliotecas locais: Bootstrap 5 e Bootstrap Icons --}}
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
  {{-- CSS próprio (depois do Bootstrap, para personalizá-lo) --}}
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  {{-- Cores da marca definidas no CMS (sobrescrevem as de style.css) --}}
  <link rel="stylesheet" href="{{ route('tema.css') }}">
  @stack('estilos')

</head>
{{-- Páginas internas usam class="pagina-interna" (menu com fundo no tema claro) --}}
<body @isset($classeBody) class="{{ $classeBody }}" @endisset>

  {{-- Atalho de acessibilidade para quem navega pelo teclado --}}
  <a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>

  {{-- Barra de progresso da leitura (animação ligada à rolagem, CSS) --}}
  <div class="barra-progresso" id="barraProgresso" aria-hidden="true"></div>

  <x-site.menu :ativo="$paginaAtiva ?? null" />

  <main id="conteudo">
    @yield('conteudo')
  </main>

  <x-site.rodape />

  {{-- Voltar ao topo: link comum; aparece ao rolar (CSS, seção 15) --}}
  <a href="#" id="btnTopo" class="btn-topo" aria-label="Voltar ao topo"><i class="bi bi-arrow-up" aria-hidden="true"></i></a>

  {{-- O site não carrega JavaScript: tudo é montado no servidor (Blade) e em CSS. --}}
</body>
</html>
