@extends('layouts.site')

@section('titulo', $tg['privacidade.titulo'].' | Clinitran Exames')
@section('descricao', 'Como a Clinitran Exames trata os seus dados pessoais, de acordo com a LGPD.')

@section('conteudo')
  <x-site.cabecalho-pagina :trilha="$tg['privacidade.titulo']" :titulo="$tg['privacidade.titulo']" />

  {{-- Texto em Markdown editável no painel (Textos do site › Todas as páginas) --}}
  <section class="secao" aria-label="{{ $tg['privacidade.titulo'] }}">
    <div class="container">
      <div class="row">
        <div class="col-12 col-lg-8 texto-formatado">
          {{ $privacidadeHtml }}
        </div>
      </div>
    </div>
  </section>
@endsection
