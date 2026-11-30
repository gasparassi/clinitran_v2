@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@section('conteudo')
  <x-site.cabecalho-pagina
      trilha="Dúvidas"
      :subtitulo="$t['cabecalho.subtitulo']"
      :titulo="$t['cabecalho.titulo']"
      :texto="$t['cabecalho.texto']" />

  {{-- ===================== PERGUNTAS FREQUENTES ===================== --}}
  <section id="duvidas" class="secao" aria-label="Perguntas e respostas">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-12 col-lg-8 revelar">
          {{-- Perguntas cadastradas no painel; a primeira já vem aberta --}}
          <div class="accordion acordeao-clinica" id="acordeaoDuvidas">
            @foreach ($duvidas as $duvida)
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button @class(['accordion-button', 'collapsed' => ! $loop->first]) type="button" data-bs-toggle="collapse"
                          data-bs-target="#duvida{{ $loop->iteration }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="duvida{{ $loop->iteration }}">
                    {{ $duvida['pergunta'] }}
                  </button>
                </h2>
                <div id="duvida{{ $loop->iteration }}" @class(['accordion-collapse collapse', 'show' => $loop->first]) data-bs-parent="#acordeaoDuvidas">
                  <div class="accordion-body texto-formatado">
                    {{ $duvida['resposta'] }}
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="col-12 col-lg-4 revelar atraso-1">
          <aside class="info-contato" aria-label="Ainda com dúvidas">
            <h2 class="h4">{{ $t['lateral.titulo'] }}</h2>
            <p>{{ $textoLateral }}</p>
            <div class="d-grid gap-2">
              <a class="btn btn-whatsapp" href="{{ $contato->whatsappLink() }}" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> {{ $t['lateral.botao_whatsapp'] }}
              </a>
              <a class="btn btn-vidro" href="{{ route('contato') }}">
                <i class="bi bi-envelope me-1" aria-hidden="true"></i> {{ $t['lateral.botao_mensagem'] }}
              </a>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </section>
@endsection
