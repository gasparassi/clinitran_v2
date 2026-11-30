{{-- Modal: Política de Privacidade --}}
<div class="modal fade modal-clinica" id="modalPrivacidade" tabindex="-1" aria-labelledby="modalPrivacidadeTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <span class="modal-icone" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
        <h2 class="modal-title" id="modalPrivacidadeTitulo">{{ $tg['privacidade.titulo'] }}</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      {{-- Texto em Markdown editável no painel (HTML digitado é escapado) --}}
      <div class="modal-body texto-formatado">
        {{ $privacidadeHtml }}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-marca" data-bs-dismiss="modal">{{ $tg['privacidade.botao'] }}</button>
      </div>
    </div>
  </div>
</div>
