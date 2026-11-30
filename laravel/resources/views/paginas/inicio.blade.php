@extends('layouts.site')

@section('titulo', 'Clinitran Exames | Exames médicos e psicotécnicos para CNH em Colatina (ES)')
@section('descricao', 'Clinitran Exames: clínica de trânsito em Colatina (ES). Exames médicos e psicotécnicos para renovação, primeira habilitação, adição e mudança de categoria da CNH, de A a E.')

@push('scripts')
  <script src="{{ asset('js/inicio.js') }}" defer></script>
@endpush

@section('conteudo')
  {{-- ===================== INÍCIO (HOME) ===================== --}}
  <section id="inicio" class="hero" aria-labelledby="tituloInicio">
    {{-- Vídeo de fundo (estrada à noite), sem som --}}
    <video class="hero-video" id="heroVideo" autoplay muted loop playsinline preload="metadata"
           poster="{{ asset('imagens/estrada-poster.jpg') }}" aria-hidden="true">
      <source src="{{ asset('videos/estrada.webm') }}" type="video/webm">
      <source src="{{ asset('videos/estrada.mp4') }}" type="video/mp4">
    </video>
    <div class="hero-sombra" aria-hidden="true"></div>

    <div class="container hero-conteudo">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-12 col-lg-6 revelar">
          <p class="status-pill" data-status>
            <span class="ponto" aria-hidden="true"></span>
            <span class="status-texto">Verificando horário...</span>
          </p>
          <h1 id="tituloInicio">
            Bem-vindo à Clinitran.
            <span class="texto-gradiente">Sua CNH começa com um bom exame.</span>
          </h1>
          <p class="hero-lead">
            Clínica de trânsito em Colatina (ES) com exames médicos e psicotécnicos para
            renovação, primeira habilitação, adição e mudança de categoria, de A a E.
          </p>
          <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="{{ url('paginas/contato.html') }}" class="btn btn-marca btn-lg">
              <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> Agendar exame
            </a>
            <a href="{{ url('paginas/simulador.html') }}" class="btn btn-vidro btn-lg">
              <i class="bi bi-signpost-split me-1" aria-hidden="true"></i> Qual exame eu preciso?
            </a>
          </div>
          <ul class="hero-chips">
            @foreach ($chips as $chip)
              <li><i class="bi {{ $chip['icone'] }}" aria-hidden="true"></i> {{ $chip['texto'] }}</li>
            @endforeach
          </ul>
        </div>

        {{-- Carrossel de imagens (Bootstrap) dentro de uma moldura de vidro --}}
        <div class="col-12 col-lg-6 revelar atraso-1">
          <div class="moldura-vidro">
            <div id="carrosselInicio" class="carousel slide carousel-fade carrossel-clinica" data-bs-ride="carousel" data-bs-interval="5500">
              <div class="carousel-indicators">
                @foreach ($slides as $slide)
                  <button type="button" data-bs-target="#carrosselInicio" data-bs-slide-to="{{ $loop->index }}"
                          @if ($loop->first) class="active" aria-current="true" @endif
                          aria-label="Slide {{ $loop->iteration }}: {{ $slide['rotulo'] }}"></button>
                @endforeach
              </div>
              <div class="carousel-inner">
                @foreach ($slides as $slide)
                  <div @class(['carousel-item', 'active' => $loop->first])>
                    <img src="{{ asset($slide['imagem']) }}" class="d-block w-100" width="1200" height="500" alt="{{ $slide['alt'] }}">
                    <div class="carousel-caption">
                      <h2 class="h5">{{ $slide['titulo'] }}</h2>
                      <p>{{ $slide['texto'] }}</p>
                    </div>
                  </div>
                @endforeach
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carrosselInicio" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carrosselInicio" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Botão para pausar o vídeo de fundo (acessibilidade) --}}
    <button type="button" class="btn-video" id="btnVideo" aria-pressed="false">
      <i class="bi bi-pause-fill" aria-hidden="true"></i>
      <span class="btn-video-texto">Pausar animação</span>
    </button>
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
        <span class="subtitulo">Em destaque</span>
        <h2 id="tituloDestaques">Nossos principais serviços</h2>
        <p>Os exames mais procurados pelos motoristas de Colatina e região.</p>
      </header>

      {{-- Cards criados pelo JavaScript a partir da lista de serviços (js/dados.js) --}}
      <div id="listaDestaques" class="row g-4"></div>

      <div class="text-center mt-5 revelar">
        <a href="{{ url('paginas/servicos.html') }}" class="btn btn-contorno btn-lg">
          Ver todos os serviços <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  {{-- ===================== ATALHOS PARA AS OUTRAS PÁGINAS ===================== --}}
  <section class="secao secao-suave" aria-labelledby="tituloAtalhos">
    <div class="container">
      <header class="titulo-secao revelar">
        <span class="subtitulo">Por onde começar</span>
        <h2 id="tituloAtalhos">Tudo o que você precisa para a sua CNH</h2>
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
          <h2 id="tituloChamada">Pronto para agendar o seu exame?</h2>
          <p class="mb-0">Atendemos de segunda a sexta, das 8h às 17h, na Vila Nova, em Colatina (ES).</p>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="{{ url('paginas/contato.html') }}" class="btn btn-marca btn-lg">
            <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> Agendar exame
          </a>
          <a class="btn btn-whatsapp btn-lg" href="https://wa.me/5527998330777" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
