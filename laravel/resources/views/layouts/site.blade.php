<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{--
    Mesma Content Security Policy do site estático: tudo é servido pelo próprio
    site e nenhum script ou estilo inline é permitido. Por isso as cores
    dinâmicas vêm de um arquivo CSS gerado pelo Laravel (/css/tema.css).
  --}}
  <meta http-equiv="Content-Security-Policy"
        content="default-src 'none'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' data:; media-src 'self'; connect-src 'self'; frame-src https://www.google.com; manifest-src 'self'; base-uri 'none'; form-action 'none'; upgrade-insecure-requests; require-trusted-types-for 'script'; trusted-types 'none'">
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

  {{-- Aplica o tema claro/escuro antes de desenhar a página (evita "piscar") --}}
  <script src="{{ asset('js/tema.js') }}"></script>
</head>
{{-- Páginas internas usam class="pagina-interna" (menu com fundo no tema claro) --}}
<body @isset($classeBody) class="{{ $classeBody }}" @endisset>

  {{-- Atalho de acessibilidade para quem navega pelo teclado --}}
  <a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>

  {{-- Barra de progresso da leitura (largura controlada pelo JavaScript) --}}
  <div class="barra-progresso" id="barraProgresso" aria-hidden="true"></div>

  <x-site.menu :ativo="$paginaAtiva ?? null" />

  <main id="conteudo">
    @yield('conteudo')
  </main>

  <x-site.modal-privacidade />

  <x-site.rodape />

  {{-- Aviso rápido (toast do Bootstrap, texto definido pelo JavaScript) --}}
  <div class="toast-container position-fixed bottom-0 start-50 translate-middle-x p-3">
    <div id="toastAviso" class="toast toast-clinica" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="2500">
      <div class="toast-body" id="toastTexto">Pronto!</div>
    </div>
  </div>

  {{-- Botão voltar ao topo (exibido pelo JavaScript) --}}
  <button type="button" id="btnTopo" class="btn-topo" aria-label="Voltar ao topo"><i class="bi bi-arrow-up" aria-hidden="true"></i></button>

  {{-- Scripts locais: Bootstrap, dados do site, funções comuns e o script de cada página --}}
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
  <script src="{{ route('dados-contato.js') }}" defer></script>
  <script src="{{ route('dados-servicos.js') }}" defer></script>
  <script src="{{ asset('js/dados.js') }}" defer></script>
  <script src="{{ asset('js/main.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
