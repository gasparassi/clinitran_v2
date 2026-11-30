@props(['servico'])

{{-- Card de serviço (Serviços e destaques da página inicial). Antes era
     montado pelo JavaScript (criarCardServico, no main.js). --}}
<div {{ $attributes->class(['col-12 col-md-6 col-lg-4']) }}>
  <article class="card card-servico h-100">
    <div class="card-body d-flex flex-column">
      <span class="card-icone"><i class="bi {{ $servico->icone }}" aria-hidden="true"></i></span>
      <span class="etiqueta">{{ $servico->nomeCategoria() }}</span>
      <h3 class="card-title">{{ $servico->titulo }}</h3>
      <p class="card-text">{{ $servico->resumo }}</p>
      <a class="btn btn-contorno mt-auto btn-detalhes" href="{{ route('servicos.detalhe', $servico->id) }}"
         aria-label="Saiba mais sobre {{ $servico->titulo }}">
        Saiba mais <i class="bi bi-arrow-right" aria-hidden="true"></i>
      </a>
    </div>
  </article>
</div>
