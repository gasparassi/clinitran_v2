<footer class="rodape">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-md-5">
        <img src="{{ asset('imagens/logo.png') }}" class="logo-rodape" width="280" height="70" alt="Logomarca Clinitran Exames">
        <p class="mt-3">Exames médicos e psicotécnicos para CNH: renovação, primeira habilitação, adição e mudança de categoria. Colatina, interior e região (ES).</p>
      </div>
      <nav class="col-6 col-md-3" aria-label="Links do rodapé">
        <h2 class="h6">Navegação</h2>
        <ul class="list-unstyled">
          <li><a href="{{ route('inicio') }}">Início</a></li>
          <li><a href="{{ url('paginas/servicos.html') }}">Serviços</a></li>
          <li><a href="{{ url('paginas/simulador.html') }}">Simulador</a></li>
          <li><a href="{{ url('paginas/sobre.html') }}">Sobre nós</a></li>
          <li><a href="{{ url('paginas/duvidas.html') }}">Dúvidas frequentes</a></li>
          <li><a href="{{ url('paginas/contato.html') }}">Contato</a></li>
          <li><button type="button" class="btn-link-acao" data-bs-toggle="modal" data-bs-target="#modalPrivacidade">Política de Privacidade</button></li>
        </ul>
      </nav>
      <div class="col-6 col-md-4">
        <h2 class="h6">Atendimento</h2>
        <ul class="list-unstyled">
          <li><i class="bi bi-clock me-1" aria-hidden="true"></i> Seg. a sex., 8h às 17h</li>
          <li><i class="bi bi-telephone me-1" aria-hidden="true"></i> <a href="tel:+552731203502">(27) 3120-3502</a></li>
          <li><i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Vila Nova, Colatina (ES)</li>
        </ul>
        <div class="redes">
          <a href="https://wa.me/5527998330777" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp da Clinitran"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
          <a href="mailto:contato@clinitran.com.br" aria-label="E-mail da Clinitran"><i class="bi bi-envelope" aria-hidden="true"></i></a>
          <a href="tel:+552731203502" aria-label="Telefone da Clinitran"><i class="bi bi-telephone" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
    <hr>
    <div class="rodape-final">
      <p class="mb-0">&copy; <span id="anoAtual">{{ now()->year }}</span> Clinitran Exames. Todos os direitos reservados.</p>
      <p class="mb-0">Desenvolvido por Elias Eder Gasparassi · Pós-graduação em Desenvolvimento Web · IFSULDEMINAS</p>
    </div>
  </div>
</footer>
