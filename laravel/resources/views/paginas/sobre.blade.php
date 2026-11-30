@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@push('scripts')
  <script src="{{ asset('js/sobre.js') }}" defer></script>
@endpush

@section('conteudo')
  <x-site.cabecalho-pagina
      trilha="Sobre nós"
      :subtitulo="$t['cabecalho.subtitulo']"
      :titulo="$t['cabecalho.titulo']"
      :texto="$t['cabecalho.texto']" />

  {{-- ===================== HISTÓRIA ===================== --}}
  <section id="sobre" class="secao" aria-labelledby="tituloSobre">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-12 col-lg-6 revelar">
          {{-- #figuraClinica: o js/sobre.js aplica o efeito 3D --}}
          <figure class="figura-clinica" id="figuraClinica">
            <img src="{{ asset($t['historia.imagem']) }}" class="img-fluid" width="600" height="450" alt="{{ $t['historia.imagem_alt'] }}">
            <figcaption class="selo-flutuante">
              <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
              <span><strong>{{ $t['historia.selo_destaque'] }}</strong> {{ $t['historia.selo_texto'] }}</span>
            </figcaption>
          </figure>
        </div>
        <div class="col-12 col-lg-6 revelar atraso-1">
          <span class="subtitulo">{{ $t['historia.subtitulo'] }}</span>
          <h2 id="tituloSobre">{{ $t['historia.titulo'] }}</h2>
          {{ $historiaHtml }}

          {{-- Números animados pelo JavaScript ao aparecerem na tela (data-alvo) --}}
          <dl class="row text-center numeros g-3 mt-2">
            @foreach ($numeros as $numero)
              <div class="col-4">
                <dt class="visually-hidden">{{ $numero['nome'] }}</dt>
                <dd><span class="numero" data-alvo="{{ $numero['valor'] }}">0</span><small>{{ $numero['legenda'] }}</small></dd>
              </div>
            @endforeach
          </dl>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== MISSÃO, VISÃO E VALORES ===================== --}}
  <section class="secao secao-suave" aria-labelledby="tituloValores">
    <div class="container">
      <header class="titulo-secao revelar">
        <span class="subtitulo">{{ $t['valores.subtitulo'] }}</span>
        <h2 id="tituloValores">{{ $t['valores.titulo'] }}</h2>
      </header>
      <div class="row g-4">
        <div class="col-12 col-md-4 revelar">
          <article class="card card-valor h-100">
            <div class="card-body">
              <span class="icone-circulo" aria-hidden="true"><i class="bi bi-bullseye"></i></span>
              <h3 class="card-title">{{ $t['missao.titulo'] }}</h3>
              <p class="card-text">{{ $t['missao.texto'] }}</p>
            </div>
          </article>
        </div>
        <div class="col-12 col-md-4 revelar atraso-1">
          <article class="card card-valor h-100">
            <div class="card-body">
              <span class="icone-circulo" aria-hidden="true"><i class="bi bi-binoculars"></i></span>
              <h3 class="card-title">{{ $t['visao.titulo'] }}</h3>
              <p class="card-text">{{ $t['visao.texto'] }}</p>
            </div>
          </article>
        </div>
        <div class="col-12 col-md-4 revelar atraso-2">
          <article class="card card-valor h-100">
            <div class="card-body">
              <span class="icone-circulo" aria-hidden="true"><i class="bi bi-heart-pulse"></i></span>
              <h3 class="card-title">{{ $t['lista_valores.titulo'] }}</h3>
              <ul class="lista-check mb-0">
                @foreach ($valores as $valor)
                  <li>{{ $valor }}</li>
                @endforeach
              </ul>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>
@endsection
