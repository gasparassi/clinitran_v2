@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@push('scripts')
  <script src="{{ asset('js/servicos.js') }}" defer></script>
@endpush

@section('conteudo')
  <x-site.cabecalho-pagina
      trilha="Serviços"
      :subtitulo="$t['cabecalho.subtitulo']"
      :titulo="$t['cabecalho.titulo']"
      :texto="$textoCabecalho" />

  {{-- ===================== LISTA DE SERVIÇOS ===================== --}}
  <section id="servicos" class="secao" aria-label="Lista de serviços">
    <div class="container">
      {{-- Filtros e busca (controlados pelo JavaScript) --}}
      <div class="barra-filtros revelar">
        <div class="filtros" role="group" aria-label="Filtrar serviços por categoria">
          <button type="button" class="btn btn-filtro ativo" data-categoria="todos" aria-pressed="true">Todos</button>
          @foreach ($categorias as $chave => $nome)
            <button type="button" class="btn btn-filtro" data-categoria="{{ $chave }}" aria-pressed="false">{{ $nome }}</button>
          @endforeach
        </div>
        <div class="busca">
          <i class="bi bi-search" aria-hidden="true"></i>
          <label for="buscaServico" class="visually-hidden">Pesquisar serviço</label>
          <input type="search" id="buscaServico" class="form-control" placeholder="Pesquisar serviço..." maxlength="40" autocomplete="off">
        </div>
      </div>
      <p class="visually-hidden" id="resultadoBusca" aria-live="polite"></p>

      {{-- Os cards são criados pelo JavaScript a partir dos serviços do painel (js/dados-servicos.js) --}}
      <div id="listaServicos" class="row g-4"></div>

      <div class="chamada-final mt-5 revelar">
        <div>
          <h2>{{ $t['chamada.titulo'] }}</h2>
          <p class="mb-0">{{ $t['chamada.texto'] }}</p>
        </div>
        <a href="{{ url('paginas/simulador.html') }}" class="btn btn-marca btn-lg">
          <i class="bi bi-signpost-split me-1" aria-hidden="true"></i> {{ $t['chamada.botao'] }}
        </a>
      </div>
    </div>
  </section>

  {{-- Modal de detalhes do serviço (conteúdo preenchido pelo JavaScript) --}}
  <div class="modal fade modal-clinica" id="modalServico" tabindex="-1" aria-labelledby="modalServicoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-icone" id="modalServicoIcone" aria-hidden="true"><i class="bi bi-eye"></i></span>
          <h2 class="modal-title" id="modalServicoTitulo">Serviço</h2>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          <p id="modalServicoDescricao"></p>
          <h3 class="h6">{{ $t['modal.inclui'] }}</h3>
          <ul id="modalServicoItens" class="lista-check"></ul>
          <p class="mb-0"><i class="bi bi-people me-1" aria-hidden="true"></i> {{ $t['modal.publico'] }} <strong id="modalServicoPublico"></strong></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-contorno" data-bs-dismiss="modal">Fechar</button>
          {{-- data-destino: o JS monta o link com ?assunto=...&mensagem=... --}}
          <a class="btn btn-marca" id="btnAgendarServico" href="{{ route('contato') }}" data-destino="{{ route('contato') }}">
            <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> {{ $t['modal.botao'] }}
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection
