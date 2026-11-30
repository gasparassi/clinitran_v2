@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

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
        {{-- Perguntas: formulário GET comum; o roteiro é calculado no servidor
             (App\Conteudo\SimuladorCnh). O #resultadoTitulo leva ao resultado. --}}
        <div class="col-12 col-lg-6 revelar">
          <form id="formSimulador" class="painel-vidro h-100" action="{{ route('simulador') }}#resultadoTitulo" method="get">
            <fieldset class="mb-4">
              <legend class="pergunta"><span class="numero-passo">1</span> {{ $t['pergunta_1'] }}</legend>
              <div class="opcoes" id="opcoesSituacao">
                @foreach ($situacoes as $valor => $situacao)
                  <input type="radio" class="btn-check" name="situacao" id="{{ $situacao['id'] }}" value="{{ $valor }}" @checked($r['situacao'] === $valor)>
                  <label class="btn btn-opcao" for="{{ $situacao['id'] }}"><i class="bi {{ $situacao['icone'] }}" aria-hidden="true"></i> {{ $situacao['rotulo'] }}</label>
                @endforeach
              </div>
            </fieldset>

            <fieldset class="mb-4">
              <legend class="pergunta"><span class="numero-passo">2</span> {{ $t['pergunta_2'] }}</legend>
              <div class="opcoes opcoes-categoria" id="opcoesCategoria">
                @foreach ($categorias as $letra => $descricao)
                  <input type="radio" class="btn-check" name="categoria" id="cat{{ $letra }}" value="{{ $letra }}" @checked($r['categoria'] === $letra)>
                  <label class="btn btn-opcao" for="cat{{ $letra }}" title="{{ $descricao }}">{{ $letra }}</label>
                @endforeach
              </div>
              {{-- Uma dica por categoria; o CSS mostra só a da categoria marcada --}}
              <div class="dicas-categoria" id="dicaCategoria">
                @foreach ($dicas as $letra => $dica)
                  <p class="dica" data-categoria="{{ $letra }}">{{ $dica }}</p>
                @endforeach
              </div>
              @if ($r['categoriaAjustada'])
                <p class="dica dica-aviso">A categoria foi ajustada: para {{ mb_strtolower($situacoes[$r['situacao']]['rotulo']) }}, as opções são {{ implode(', ', $permitidas[$r['situacao']]) }}.</p>
              @endif
            </fieldset>

            <fieldset>
              <legend class="pergunta"><span class="numero-passo">3</span> {{ $t['pergunta_3'] }}</legend>
              <div class="row g-3">
                <div class="col-12 col-sm-6">
                  <label for="simNascimento" class="form-label">{{ $t['campo.nascimento'] }}</label>
                  <input type="date" @class(['form-control', 'is-invalid' => $roteiro['erroNascimento'] !== '']) id="simNascimento" name="nascimento"
                         value="{{ $r['nascimento'] }}" max="{{ $hoje }}" aria-describedby="erroNascimento">
                  <div class="invalid-feedback" id="erroNascimento">{{ $roteiro['erroNascimento'] }}</div>
                </div>
                <div class="col-12 col-sm-6 d-flex align-items-end">
                  <div class="form-check form-switch interruptor">
                    <input class="form-check-input" type="checkbox" role="switch" id="simRemunerada" name="remunerada" value="1" @checked($r['remunerada'])>
                    <label class="form-check-label" for="simRemunerada">{{ $t['campo.remunerada'] }}</label>
                  </div>
                </div>
              </div>
            </fieldset>

            <button type="submit" class="btn btn-marca w-100 mt-4">
              <i class="bi bi-signpost-split me-1" aria-hidden="true"></i> Ver meu roteiro
            </button>
          </form>
        </div>

        {{-- Resultado (calculado no servidor) --}}
        <div class="col-12 col-lg-6 revelar atraso-1">
          <article class="painel-resultado h-100" aria-labelledby="resultadoTitulo">
            <h2 id="resultadoTitulo" class="h3">{{ $t['resultado.titulo'] }}</h2>
            <div id="resultadoSimulador">
              <ol class="roteiro">
                @foreach ($roteiro['etapas'] as $etapa)
                  <li @class(['opcional' => $etapa['opcional']])>
                    <span class="roteiro-icone"><i class="bi {{ $etapa['icone'] }}" aria-hidden="true"></i></span>
                    <div><strong>{{ $etapa['titulo'] }}</strong><small>{{ $etapa['detalhe'] }}</small></div>
                  </li>
                @endforeach
              </ol>

              @if ($roteiro['avisoIdade'])
                <p class="alert alert-warning mt-3 mb-0">{{ $roteiro['avisoIdade'] }}</p>
              @endif

              <div class="validade">
                <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                <div><strong>{{ $roteiro['validade']['titulo'] }}</strong><div>{{ $roteiro['validade']['texto'] }}</div></div>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
              {{-- Leva o roteiro para o formulário de contato --}}
              <a class="btn btn-marca" id="btnUsarSimulacao" href="{{ $roteiro['linkAgendar'] }}">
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
