@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@push('scripts')
  <script src="{{ asset('js/simulador.js') }}" defer></script>
@endpush

@section('conteudo')
  <x-site.cabecalho-pagina
      trilha="Simulador"
      :subtitulo="$t['cabecalho.subtitulo']"
      :titulo="$t['cabecalho.titulo']"
      :texto="$t['cabecalho.texto']" />

  {{-- ===================== SIMULADOR ===================== --}}
  <section id="simulador" class="secao secao-escura" aria-label="Simulador de exames">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        {{-- Perguntas (as regras ficam no js/simulador.js) --}}
        <div class="col-12 col-lg-6 revelar">
          <form id="formSimulador" class="painel-vidro h-100" novalidate>
            <fieldset class="mb-4">
              <legend class="pergunta"><span class="numero-passo">1</span> {{ $t['pergunta_1'] }}</legend>
              <div class="opcoes" id="opcoesSituacao">
                @foreach ($situacoes as $valor => $situacao)
                  <input type="radio" class="btn-check" name="situacao" id="{{ $situacao['id'] }}" value="{{ $valor }}" @checked($loop->first)>
                  <label class="btn btn-opcao" for="{{ $situacao['id'] }}"><i class="bi {{ $situacao['icone'] }}" aria-hidden="true"></i> {{ $situacao['rotulo'] }}</label>
                @endforeach
              </div>
            </fieldset>

            <fieldset class="mb-4">
              <legend class="pergunta"><span class="numero-passo">2</span> {{ $t['pergunta_2'] }}</legend>
              <div class="opcoes opcoes-categoria" id="opcoesCategoria">
                @foreach ($categorias as $letra => $descricao)
                  <input type="radio" class="btn-check" name="categoria" id="cat{{ $letra }}" value="{{ $letra }}" @checked($letra === 'B')>
                  <label class="btn btn-opcao" for="cat{{ $letra }}" title="{{ $descricao }}">{{ $letra }}</label>
                @endforeach
              </div>
              <p class="dica" id="dicaCategoria" aria-live="polite">Categoria B: carros de passeio.</p>
            </fieldset>

            <fieldset>
              <legend class="pergunta"><span class="numero-passo">3</span> {{ $t['pergunta_3'] }}</legend>
              <div class="row g-3">
                <div class="col-12 col-sm-6">
                  <label for="simNascimento" class="form-label">{{ $t['campo.nascimento'] }}</label>
                  <input type="date" class="form-control" id="simNascimento">
                  <div class="invalid-feedback" id="erroNascimento"></div>
                </div>
                <div class="col-12 col-sm-6 d-flex align-items-end">
                  <div class="form-check form-switch interruptor">
                    <input class="form-check-input" type="checkbox" role="switch" id="simRemunerada">
                    <label class="form-check-label" for="simRemunerada">{{ $t['campo.remunerada'] }}</label>
                  </div>
                </div>
              </div>
            </fieldset>
          </form>
        </div>

        {{-- Resultado (montado pelo JavaScript) --}}
        <div class="col-12 col-lg-6 revelar atraso-1">
          <article class="painel-resultado h-100" aria-labelledby="resultadoTitulo">
            <h2 id="resultadoTitulo" class="h3">{{ $t['resultado.titulo'] }}</h2>
            <div id="resultadoSimulador" aria-live="polite"></div>
            <div class="d-flex flex-wrap gap-2 mt-4">
              {{-- data-destino: o JS monta o link com ?assunto=...&mensagem=... --}}
              <a class="btn btn-marca" id="btnUsarSimulacao" href="{{ route('contato') }}" data-destino="{{ route('contato') }}">
                <i class="bi bi-send-check me-1" aria-hidden="true"></i> {{ $t['resultado.botao'] }}
              </a>
            </div>
            <p class="aviso-legal">
              <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
              {{ $t['resultado.aviso'] }}
            </p>
          </article>
        </div>
      </div>
    </div>
  </section>
@endsection
