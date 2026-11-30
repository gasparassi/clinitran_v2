@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@section('conteudo')
  <x-site.cabecalho-pagina
      trilha="Serviços"
      :subtitulo="$t['cabecalho.subtitulo']"
      :titulo="$t['cabecalho.titulo']"
      :texto="$textoCabecalho" />

  {{-- ===================== LISTA DE SERVIÇOS ===================== --}}
  <section id="servicos" class="secao" aria-label="Lista de serviços">
    <div class="container">
      {{-- Filtros e busca: formulário GET comum, filtrado no servidor --}}
      <form class="barra-filtros revelar" action="{{ route('servicos') }}" method="get" role="search">
        <div class="filtros" role="group" aria-label="Filtrar serviços por categoria">
          {{-- Cada botão envia a categoria junto com o texto da busca --}}
          <button type="submit" name="categoria" value="" @class(['btn btn-filtro', 'ativo' => ! $categoriaAtual]) aria-pressed="{{ $categoriaAtual ? 'false' : 'true' }}">Todos</button>
          @foreach ($categorias as $chave => $nome)
            <button type="submit" name="categoria" value="{{ $chave }}" @class(['btn btn-filtro', 'ativo' => $categoriaAtual === $chave]) aria-pressed="{{ $categoriaAtual === $chave ? 'true' : 'false' }}">{{ $nome }}</button>
          @endforeach
        </div>
        <div class="busca">
          <i class="bi bi-search" aria-hidden="true"></i>
          <label for="buscaServico" class="visually-hidden">Pesquisar serviço</label>
          <input type="search" id="buscaServico" name="busca" value="{{ $busca }}" class="form-control" placeholder="Pesquisar serviço..." maxlength="40" autocomplete="off">
          @if ($categoriaAtual)
            <input type="hidden" name="categoria" value="{{ $categoriaAtual }}">
          @endif
          <button type="submit" class="visually-hidden">Pesquisar</button>
        </div>
      </form>
      <p class="visually-hidden" id="resultadoBusca" role="status">{{ $servicos->count() }} serviço(s) encontrado(s).</p>

      <div id="listaServicos" class="row g-4">
        @forelse ($servicos as $servico)
          <x-site.card-servico :servico="$servico" />
        @empty
          <div class="col-12">
            <p class="sem-resultados"><i class="bi bi-search" aria-hidden="true"></i> Nenhum serviço encontrado. Tente outra palavra ou categoria.
              <a href="{{ route('servicos') }}">Ver todos</a></p>
          </div>
        @endforelse
      </div>

      <div class="chamada-final mt-5 revelar">
        <div>
          <h2>{{ $t['chamada.titulo'] }}</h2>
          <p class="mb-0">{{ $t['chamada.texto'] }}</p>
        </div>
        <a href="{{ route('simulador') }}" class="btn btn-marca btn-lg">
          <i class="bi bi-signpost-split me-1" aria-hidden="true"></i> {{ $t['chamada.botao'] }}
        </a>
      </div>
    </div>
  </section>

@endsection
