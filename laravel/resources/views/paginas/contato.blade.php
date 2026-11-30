@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@php
  // Campo com erro: classe do Bootstrap + atributos de acessibilidade.
  $invalido = fn (string $campo) => $errors->has($campo);
@endphp

@section('conteudo')
  <x-site.cabecalho-pagina
      trilha="Contato"
      :subtitulo="$t['cabecalho.subtitulo']"
      :titulo="$t['cabecalho.titulo']"
      :texto="$t['cabecalho.texto']" />

  {{-- ===================== CONTATO ===================== --}}
  <section id="contato" class="secao" aria-label="Informações de contato e formulário">
    <div class="container">
      <div class="row g-4">
        {{-- Informações de contato (editáveis no painel, em "Dados de contato") --}}
        <div class="col-12 col-lg-5 revelar">
          <aside class="info-contato h-100" aria-label="Informações de contato">
            <p @class(['status-pill status-claro', $status['aberto'] ? 'aberto' : 'fechado'])>
              <span class="ponto" aria-hidden="true"></span>
              <span class="status-texto">{{ $status['texto'] }}</span>
            </p>
            <ul class="list-unstyled lista-contato">
              <li>
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <div>
                  <address class="mb-1" id="enderecoClinica">{{ $contato->endereco }}</address>
                  <a class="btn-link-acao" href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($contato->endereco) }}" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Abrir no Google Maps
                  </a>
                </div>
              </li>
              <li><i class="bi bi-telephone" aria-hidden="true"></i> <a href="{{ $contato->telefoneLink() }}">{{ $contato->telefoneFormatado() }}</a></li>
              <li><i class="bi bi-whatsapp" aria-hidden="true"></i> <a href="{{ $contato->whatsappLink() }}" target="_blank" rel="noopener noreferrer">{{ $contato->whatsappFormatado() }}</a></li>
              <li><i class="bi bi-envelope" aria-hidden="true"></i> <a href="mailto:{{ $contato->email }}">{{ $contato->email }}</a></li>
            </ul>

            <h2 class="h6 mt-4">{{ $t['horarios.titulo'] }}</h2>
            {{-- A linha do dia de hoje recebe a classe "hoje" --}}
            <ul class="list-unstyled horarios" id="listaHorarios">
              <li @class(['hoje' => now()->isWeekday()])><span>{{ $t['horarios.dias_uteis'] }}</span> <span>{{ $contato->horarioIntervalo() }}</span></li>
              <li @class(['hoje' => now()->isWeekend()])><span>{{ $t['horarios.fechado'] }}</span> <span>Fechado</span></li>
            </ul>

            {{-- O mapa do Google só é carregado quando o visitante pede (privacidade):
                 o botão é um link que recarrega a página com ?mapa=1. --}}
            @if ($mostrarMapa)
              <div class="mapa-area carregado" id="mapaArea">
                <iframe class="mapa" title="Mapa com a localização da Clinitran Exames"
                        src="https://www.google.com/maps?q={{ rawurlencode($contato->endereco) }}&amp;output=embed"
                        loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                        sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"></iframe>
              </div>
            @else
              <div class="mapa-area" id="mapaArea">
                <i class="bi bi-map" aria-hidden="true"></i>
                <p>{{ $t['mapa.texto'] }}</p>
                <a class="btn btn-contorno btn-sm" id="btnMapa" href="{{ route('contato', ['mapa' => 1]) }}#mapaArea">{{ $t['mapa.botao'] }}</a>
              </div>
            @endif
          </aside>
        </div>

        {{-- Formulário: enviado ao servidor, que confere os campos e devolve o
             link do WhatsApp ou do e-mail com a mensagem pronta (nada é gravado). --}}
        <div class="col-12 col-lg-7 revelar atraso-1">
          <form id="formContato" class="form-clinica" action="{{ route('contato.enviar') }}#formContato" method="post" novalidate>
            @csrf

            @if ($envio && ! $envio['robo'])
              <div id="alertaFormulario" class="alert alert-success" role="status" tabindex="-1">
                <strong class="d-block">Tudo certo, {{ $envio['primeiroNome'] }}! Sua mensagem está pronta.</strong>
                <span>Confira o resumo e toque no botão para enviá-la à clínica:</span>
                <ul class="resumo-envio">
                  <li>Assunto: {{ $envio['assunto'] }}</li>
                  <li>Telefone: {{ $envio['telefone'] }}</li>
                  @if ($envio['dataPreferida'])
                    <li>Data de preferência: {{ $envio['dataPreferida'] }}</li>
                  @endif
                </ul>
                @if ($envio['canal'] === 'email')
                  <a class="btn btn-marca" href="{{ $envio['link'] }}"><i class="bi bi-envelope me-1" aria-hidden="true"></i>Abrir meu e-mail</a>
                @else
                  <a class="btn btn-whatsapp" href="{{ $envio['link'] }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Abrir o WhatsApp</a>
                @endif
              </div>
            @elseif ($envio)
              <div id="alertaFormulario" class="alert alert-success" role="status">Obrigado!</div>
            @elseif ($errors->any())
              <div id="alertaFormulario" class="alert alert-danger" role="alert">
                <strong class="d-block">Verifique os campos destacados em vermelho.</strong>
              </div>
            @endif

            <div class="row g-3">
              <div class="col-12">
                <label for="nome" class="form-label">Nome completo *</label>
                <input type="text" @class(['form-control', 'is-invalid' => $invalido('nome')]) id="nome" name="nome" value="{{ $v['nome'] ?? '' }}"
                       placeholder="Seu nome" maxlength="80" autocomplete="name" aria-describedby="erro-nome" required
                       @if ($invalido('nome')) aria-invalid="true" @endif @if ($preenchido) autofocus @endif>
                <div class="invalid-feedback" id="erro-nome">{{ $errors->first('nome') }}</div>
              </div>
              <div class="col-12 col-md-6">
                <label for="email" class="form-label">E-mail *</label>
                <input type="email" @class(['form-control', 'is-invalid' => $invalido('email')]) id="email" name="email" value="{{ $v['email'] ?? '' }}"
                       placeholder="voce@email.com" maxlength="100" autocomplete="email" aria-describedby="erro-email" required
                       @if ($invalido('email')) aria-invalid="true" @endif>
                <div class="invalid-feedback" id="erro-email">{{ $errors->first('email') }}</div>
              </div>
              <div class="col-12 col-md-6">
                <label for="telefone" class="form-label">Telefone *</label>
                <input type="tel" @class(['form-control', 'is-invalid' => $invalido('telefone')]) id="telefone" name="telefone" value="{{ $v['telefone'] ?? '' }}"
                       placeholder="(27) 99999-9999" maxlength="16" autocomplete="tel" inputmode="tel" aria-describedby="erro-telefone" required
                       @if ($invalido('telefone')) aria-invalid="true" @endif>
                <div class="invalid-feedback" id="erro-telefone">{{ $errors->first('telefone') }}</div>
              </div>
              <div class="col-12">
                <label for="assunto" class="form-label">Assunto *</label>
                <select @class(['form-select', 'is-invalid' => $invalido('assunto')]) id="assunto" name="assunto" aria-describedby="erro-assunto" required
                        @if ($invalido('assunto')) aria-invalid="true" @endif>
                  <option value="">Selecione...</option>
                  @foreach ($assuntos as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(($v['assunto'] ?? '') === $valor)>{{ $rotulo }}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback" id="erro-assunto">{{ $errors->first('assunto') }}</div>
              </div>
              {{-- Aparece só quando o assunto é um exame (CSS :has, sem JavaScript) --}}
              <div class="col-12 grupo-data" id="grupoData">
                <label for="dataPreferida" class="form-label">Data de preferência para o exame *</label>
                <input type="date" @class(['form-control', 'is-invalid' => $invalido('dataPreferida')]) id="dataPreferida" name="dataPreferida" value="{{ $v['dataPreferida'] ?? '' }}"
                       min="{{ $hoje }}" aria-describedby="erro-dataPreferida" @if ($invalido('dataPreferida')) aria-invalid="true" @endif>
                <div class="invalid-feedback" id="erro-dataPreferida">{{ $errors->first('dataPreferida') }}</div>
              </div>
              <div class="col-12">
                <label for="mensagem" class="form-label">Mensagem *</label>
                <textarea @class(['form-control', 'is-invalid' => $invalido('mensagem')]) id="mensagem" name="mensagem" rows="4" maxlength="500"
                          placeholder="Como podemos ajudar?" aria-describedby="erro-mensagem dicaMensagem" required
                          @if ($invalido('mensagem')) aria-invalid="true" @endif>{{ $v['mensagem'] ?? '' }}</textarea>
                <div class="d-flex justify-content-between gap-2">
                  <div class="invalid-feedback d-block" id="erro-mensagem">{{ $errors->first('mensagem') }}</div>
                  <small class="contador" id="dicaMensagem">Até 500 caracteres</small>
                </div>
              </div>
              <fieldset class="col-12">
                <legend class="form-label">Como prefere enviar? *</legend>
                <div class="opcoes">
                  <input type="radio" class="btn-check" name="canal" id="canalWhatsapp" value="whatsapp" @checked(($v['canal'] ?? 'whatsapp') !== 'email')>
                  <label class="btn btn-opcao btn-opcao-claro" for="canalWhatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp</label>
                  <input type="radio" class="btn-check" name="canal" id="canalEmail" value="email" @checked(($v['canal'] ?? '') === 'email')>
                  <label class="btn btn-opcao btn-opcao-claro" for="canalEmail"><i class="bi bi-envelope" aria-hidden="true"></i> E-mail</label>
                </div>
              </fieldset>
              {{-- Armadilha para robôs (honeypot): invisível para pessoas, deve ficar vazio --}}
              <div class="campo-oculto" aria-hidden="true">
                <label for="empresaSite">Não preencha este campo</label>
                <input type="text" id="empresaSite" name="empresaSite" tabindex="-1" autocomplete="off">
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input @class(['form-check-input', 'is-invalid' => $invalido('aceite')]) type="checkbox" id="aceite" name="aceite" value="1" aria-describedby="erro-aceite"
                         @checked(! empty($v['aceite'])) @if ($invalido('aceite')) aria-invalid="true" @endif>
                  <label class="form-check-label" for="aceite">
                    Li e concordo com a
                    <a href="{{ route('privacidade') }}" target="_blank">{{ $tg['privacidade.titulo'] }}</a> (abre em outra aba). *
                  </label>
                  <div class="invalid-feedback" id="erro-aceite">{{ $errors->first('aceite') }}</div>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-marca btn-lg w-100" id="btnEnviar">
                  <i class="bi bi-send me-1" aria-hidden="true"></i> <span>{{ $t['formulario.botao'] }}</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
