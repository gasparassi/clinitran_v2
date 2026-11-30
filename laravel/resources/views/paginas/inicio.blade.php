@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@push('scripts')
  <script src="{{ asset('js/inicio.js') }}" defer></script>
@endpush

@section('conteudo')
  {{-- ===================== INÍCIO (HOME) ===================== --}}
  <section id="inicio" class="hero" aria-labelledby="tituloInicio">
    {{-- Vídeo de fundo (estrada à noite), sem som. Com a animação pausada
         pelo visitante, fica só a imagem de fundo do .hero (CSS). --}}
    @unless ($animacaoPausada)
      <video class="hero-video" id="heroVideo" autoplay muted loop playsinline preload="metadata"
             poster="{{ asset('imagens/estrada-poster.jpg') }}" aria-hidden="true">
        <source src="{{ asset('videos/estrada.webm') }}" type="video/webm">
        <source src="{{ asset('videos/estrada.mp4') }}" type="video/mp4">
      </video>
    @endunless
    <div class="hero-sombra" aria-hidden="true"></div>

    <div class="container hero-conteudo">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-12 col-lg-6 revelar">
          <p @class(['status-pill', $status['aberto'] ? 'aberto' : 'fechado'])>
            <span class="ponto" aria-hidden="true"></span>
            <span class="status-texto">{{ $status['texto'] }}</span>
          </p>
          <h1 id="tituloInicio">
            {{ $t['hero.titulo'] }}
            <span class="texto-gradiente">{{ $t['hero.destaque'] }}</span>
          </h1>
          <p class="hero-lead">
            {{ $t['hero.texto'] }}
          </p>
          <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="{{ route('contato') }}" class="btn btn-marca btn-lg">
              <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> {{ $t['hero.botao_agendar'] }}
            </a>
            <a href="{{ route('simulador') }}" class="btn btn-vidro btn-lg">
              <i class="bi bi-signpost-split me-1" aria-hidden="true"></i> {{ $t['hero.botao_simulador'] }}
            </a>
          </div>
          <ul class="hero-chips">
            @foreach ($chips as $chip)
              <li><i class="bi {{ $chip['icone'] }}" aria-hidden="true"></i> {{ $chip['texto'] }}</li>
            @endforeach
          </ul>
        </div>

        {{-- Carrossel de imagens (Bootstrap) dentro de uma moldura de vidro.
             Slides editáveis no painel; setas e marcadores só com 2 ou mais. --}}
        @if (count($slides) > 0)
        <div class="col-12 col-lg-6 revelar atraso-1">
          <div class="moldura-vidro">
            <div id="carrosselInicio" class="carousel slide carousel-fade carrossel-clinica" data-bs-ride="carousel" data-bs-interval="5500">
              @if (count($slides) > 1)
              <div class="carousel-indicators">
                @foreach ($slides as $slide)
                  <button type="button" data-bs-target="#carrosselInicio" data-bs-slide-to="{{ $loop->index }}"
                          @if ($loop->first) class="active" aria-current="true" @endif
                          aria-label="Slide {{ $loop->iteration }}: {{ $slide['titulo'] }}"></button>
                @endforeach
              </div>
              @endif
              <div class="carousel-inner">
                @foreach ($slides as $slide)
                  <div @class(['carousel-item', 'active' => $loop->first])>
                    <img src="{{ $slide['url'] }}" class="d-block w-100" width="1200" height="500" alt="{{ $slide['alt'] }}">
                    <div class="carousel-caption">
                      <h2 class="h5">{{ $slide['titulo'] }}</h2>
                      <p>{{ $slide['texto'] }}</p>
                    </div>
                  </div>
                @endforeach
              </div>
              @if (count($slides) > 1)
              <button class="carousel-control-prev" type="button" data-bs-target="#carrosselInicio" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carrosselInicio" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
              </button>
              @endif
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>

    {{-- Pausar o vídeo e a faixa animada (acessibilidade). Link comum: grava
         a escolha em cookie e volta para esta página. --}}
    <a class="btn-video" id="btnVideo" href="{{ route('preferencias.animacao', ['voltar' => request()->getRequestUri()]) }}">
      <i class="bi {{ $animacaoPausada ? 'bi-play-fill' : 'bi-pause-fill' }}" aria-hidden="true"></i>
      <span class="btn-video-texto">{{ $animacaoPausada ? 'Reproduzir animação' : 'Pausar animação' }}</span>
    </a>
    <a href="#destaques" class="indicador-rolagem" aria-label="Rolar para os destaques"><span></span></a>
  </section>

  {{-- Faixa animada com os serviços (decorativa). A lista se repete 4 vezes
       para a rolagem contínua não mostrar espaço vazio. --}}
  <div class="faixa-envoltorio" aria-hidden="true">
    <div class="faixa-rolante">
      <div class="faixa-trilho">
        @for ($i = 0; $i < 4; $i++)
          @foreach ($faixa as $item)
            <span>{{ $item }}</span><i class="bi bi-circle-fill"></i>
          @endforeach
        @endfor
      </div>
    </div>
  </div>

  {{-- ===================== DESTAQUES DOS SERVIÇOS ===================== --}}
  <section id="destaques" class="secao" aria-labelledby="tituloDestaques">
    <div class="container">
      <header class="titulo-secao revelar">
        <span class="subtitulo">{{ $t['destaques.subtitulo'] }}</span>
        <h2 id="tituloDestaques">{{ $t['destaques.titulo'] }}</h2>
        <p>{{ $t['destaques.texto'] }}</p>
      </header>

      {{-- Cards criados pelo JavaScript a partir da lista de serviços (js/dados.js) --}}
      <div id="listaDestaques" class="row g-4" data-destino="{{ route('servicos') }}"></div>

      <div class="text-center mt-5 revelar">
        <a href="{{ route('servicos') }}" class="btn btn-contorno btn-lg">
          {{ $t['destaques.botao'] }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  {{-- ===================== ATALHOS PARA AS OUTRAS PÁGINAS ===================== --}}
  <section class="secao secao-suave" aria-labelledby="tituloAtalhos">
    <div class="container">
      <header class="titulo-secao revelar">
        <span class="subtitulo">{{ $t['atalhos.subtitulo'] }}</span>
        <h2 id="tituloAtalhos">{{ $t['atalhos.titulo'] }}</h2>
      </header>
      <div class="row g-4">
        @foreach ($atalhos as $atalho)
          <div @class(['col-12 col-md-4 revelar', 'atraso-' . $loop->index => ! $loop->first])>
            <a class="card card-atalho h-100" href="{{ $atalho['url'] }}">
              <span class="card-body">
                <span class="icone-circulo" aria-hidden="true"><i class="bi {{ $atalho['icone'] }}"></i></span>
                <span class="h4 d-block">{{ $atalho['titulo'] }}</span>
                <span class="d-block">{{ $atalho['texto'] }}</span>
                <span class="atalho-seta">{{ $atalho['acao'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
              </span>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== CHAMADA PARA O AGENDAMENTO ===================== --}}
  <section class="secao" aria-labelledby="tituloChamada">
    <div class="container">
      <div class="chamada-final revelar">
        <div>
          <h2 id="tituloChamada">{{ $t['chamada.titulo'] }}</h2>
          <p class="mb-0">{{ $chamadaTexto }}</p>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="{{ route('contato') }}" class="btn btn-marca btn-lg">
            <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> {{ $t['chamada.botao'] }}
          </a>
          <a class="btn btn-whatsapp btn-lg" href="{{ $contato->whatsappLink() }}" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
