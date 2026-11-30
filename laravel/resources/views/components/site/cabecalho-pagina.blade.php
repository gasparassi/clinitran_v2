@props(['titulo', 'subtitulo' => null, 'texto' => null, 'trilha', 'pai' => null])

{{-- Cabeçalho das páginas internas, com trilha de navegação (breadcrumb).
     $trilha é o nome da página atual, mostrado depois de "Início".
     $pai (opcional): ['rotulo' => ..., 'url' => ...], um nível intermediário. --}}
<section class="cabecalho-pagina" aria-labelledby="tituloPagina">
  <div class="container revelar">
    <nav aria-label="Trilha de navegação">
      <ol class="breadcrumb breadcrumb-clinica">
        <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Início</a></li>
        @if ($pai)
          <li class="breadcrumb-item"><a href="{{ $pai['url'] }}">{{ $pai['rotulo'] }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $trilha }}</li>
      </ol>
    </nav>
    @if ($subtitulo)
      <span class="subtitulo">{{ $subtitulo }}</span>
    @endif
    <h1 id="tituloPagina">{{ $titulo }}</h1>
    @if ($texto)
      <p>{{ $texto }}</p>
    @endif
  </div>
</section>
