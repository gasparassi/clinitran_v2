@extends('layouts.site')

@section('titulo', $t['seo.titulo'])
@section('descricao', $t['seo.descricao'])

@push('scripts')
  <script src="{{ asset('js/contato.js') }}" defer></script>
@endpush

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
                  <button type="button" class="btn-link-acao" id="btnCopiarEndereco">
                    <i class="bi bi-copy" aria-hidden="true"></i> Copiar endereço
                  </button>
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

            {{-- O mapa do Google só é carregado quando o visitante clica (privacidade) --}}
            <div class="mapa-area" id="mapaArea">
              <i class="bi bi-map" aria-hidden="true"></i>
              <p>{{ $t['mapa.texto'] }}</p>
              <button type="button" class="btn btn-contorno btn-sm" id="btnMapa">{{ $t['mapa.botao'] }}</button>
            </div>
          </aside>
        </div>

        {{-- Formulário (validado com JavaScript; a mensagem é aberta no WhatsApp
             ou no e-mail do visitante, nada é enviado ao servidor) --}}
        <div class="col-12 col-lg-7 revelar atraso-1">
          <form id="formContato" class="form-clinica" novalidate>
            <div class="row g-3">
              <div class="col-12">
                <label for="nome" class="form-label">Nome completo *</label>
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Seu nome" maxlength="80" autocomplete="name" aria-describedby="erro-nome" required>
                <div class="invalid-feedback" id="erro-nome"></div>
              </div>
              <div class="col-12 col-md-6">
                <label for="email" class="form-label">E-mail *</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="voce@email.com" maxlength="100" autocomplete="email" aria-describedby="erro-email" required>
                <div class="invalid-feedback" id="erro-email"></div>
              </div>
              <div class="col-12 col-md-6">
                <label for="telefone" class="form-label">Telefone *</label>
                <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(27) 99999-9999" maxlength="15" autocomplete="tel" inputmode="numeric" aria-describedby="erro-telefone" required>
                <div class="invalid-feedback" id="erro-telefone"></div>
              </div>
              <div class="col-12">
                <label for="assunto" class="form-label">Assunto *</label>
                <select class="form-select" id="assunto" name="assunto" aria-describedby="erro-assunto" required>
                  <option value="">Selecione...</option>
                  @foreach ($assuntos as $valor => $rotulo)
                    <option value="{{ $valor }}">{{ $rotulo }}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback" id="erro-assunto"></div>
              </div>
              {{-- Exibido apenas quando o assunto é um exame (evento change) --}}
              <div class="col-12 d-none" id="grupoData">
                <label for="dataPreferida" class="form-label">Data de preferência para o exame *</label>
                <input type="date" class="form-control" id="dataPreferida" name="dataPreferida" aria-describedby="erro-dataPreferida">
                <div class="invalid-feedback" id="erro-dataPreferida"></div>
              </div>
              <div class="col-12">
                <label for="mensagem" class="form-label">Mensagem *</label>
                <textarea class="form-control" id="mensagem" name="mensagem" rows="4" maxlength="500" placeholder="Como podemos ajudar?" aria-describedby="erro-mensagem contadorMensagem" required></textarea>
                <div class="d-flex justify-content-between gap-2">
                  <div class="invalid-feedback d-block" id="erro-mensagem"></div>
                  <small class="contador" id="contadorMensagem">0/500</small>
                </div>
              </div>
              <fieldset class="col-12">
                <legend class="form-label">Como prefere enviar? *</legend>
                <div class="opcoes">
                  <input type="radio" class="btn-check" name="canal" id="canalWhatsapp" value="whatsapp" checked>
                  <label class="btn btn-opcao btn-opcao-claro" for="canalWhatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp</label>
                  <input type="radio" class="btn-check" name="canal" id="canalEmail" value="email">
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
                  <input class="form-check-input" type="checkbox" id="aceite" name="aceite" aria-describedby="erro-aceite">
                  <label class="form-check-label" for="aceite">
                    Li e concordo com a
                    <button type="button" class="btn-link-acao" data-bs-toggle="modal" data-bs-target="#modalPrivacidade">{{ $tg['privacidade.titulo'] }}</button>. *
                  </label>
                  <div class="invalid-feedback" id="erro-aceite"></div>
                </div>
              </div>
              <div class="col-12">
                <div id="alertaFormulario" class="alert d-none" role="status" tabindex="-1"></div>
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
