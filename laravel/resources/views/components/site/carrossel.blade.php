@props(['slides'])

{{--
  Carrossel sem JavaScript: um botão de rádio (escondido) por slide; os
  marcadores e as setas são <label> desses rádios, e o CSS desloca a faixa
  conforme o rádio marcado (:has). A página não "pula" como aconteceria com
  links #slide, e pelo teclado as setas do teclado trocam de slide.
  Limite: o CSS cobre até App\Models\Slide::MAXIMO slides.
--}}
@php $total = count($slides); @endphp

<div class="carrossel-clinica" id="carrosselInicio">
  @foreach ($slides as $slide)
    <input type="radio" name="carrosselSlide" id="carrosselSlide{{ $loop->iteration }}" class="carrossel-radio"
           aria-label="Slide {{ $loop->iteration }}: {{ $slide['titulo'] }}" @checked($loop->first)>
  @endforeach

  <div class="carrossel-trilho">
    @foreach ($slides as $slide)
      <figure class="carrossel-slide">
        <img src="{{ $slide['url'] }}" class="d-block w-100" width="1200" height="500" alt="{{ $slide['alt'] }}">
        <figcaption class="carousel-caption">
          <h2 class="h5">{{ $slide['titulo'] }}</h2>
          <p>{{ $slide['texto'] }}</p>
        </figcaption>
      </figure>
    @endforeach
  </div>

  @if ($total > 1)
    <div class="carousel-indicators" aria-hidden="true">
      @foreach ($slides as $slide)
        <label for="carrosselSlide{{ $loop->iteration }}" title="Slide {{ $loop->iteration }}"></label>
      @endforeach
    </div>

    {{-- Setas: para cada slide, um par anterior/próximo; o CSS mostra só o do slide atual --}}
    <div class="carrossel-setas" aria-hidden="true">
      @for ($i = 1; $i <= $total; $i++)
        <label for="carrosselSlide{{ $i === 1 ? $total : $i - 1 }}" class="carousel-control-prev" data-de="{{ $i }}">
          <span class="carousel-control-prev-icon"></span>
        </label>
        <label for="carrosselSlide{{ $i === $total ? 1 : $i + 1 }}" class="carousel-control-next" data-de="{{ $i }}">
          <span class="carousel-control-next-icon"></span>
        </label>
      @endfor
    </div>
  @endif
</div>
