@extends('layouts.site')

@section('titulo', $servico->titulo.' | Clinitran Exames')
@section('descricao', $servico->resumo)

@section('conteudo')
  <x-site.cabecalho-pagina
      :trilha="$servico->titulo"
      :pai="['rotulo' => 'Serviços', 'url' => route('servicos')]"
      :subtitulo="$servico->nomeCategoria()"
      :titulo="$servico->titulo"
      :texto="$servico->resumo" />

  {{-- Detalhes do serviço (antes era um modal aberto pelo JavaScript) --}}
  <section class="secao" aria-labelledby="tituloInclui">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-start">
        <div class="col-12 col-lg-7 revelar">
          <p class="lead">{{ $servico->descricao }}</p>

          <h2 class="h5" id="tituloInclui">{{ $t['modal.inclui'] }}</h2>
          <ul class="lista-check">
            @foreach ($servico->itens as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>

          <p><i class="bi bi-people me-1" aria-hidden="true"></i> {{ $t['modal.publico'] }} <strong>{{ $servico->publico }}</strong></p>
        </div>

        <div class="col-12 col-lg-5 revelar atraso-1">
          <aside class="info-contato text-center" aria-label="Agendar">
            <span class="icone-circulo" aria-hidden="true"><i class="bi {{ $servico->icone }}"></i></span>
            <div class="d-grid gap-2 mt-2">
              <a class="btn btn-marca btn-lg" href="{{ $servico->linkAgendar() }}">
                <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> {{ $t['modal.botao'] }}
              </a>
              <a class="btn btn-contorno" href="{{ route('servicos') }}">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Ver todos os serviços
              </a>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </section>
@endsection
