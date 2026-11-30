/* ==========================================================
   Clinitran - tema.js
   Carregado no <head>, antes do conteúdo, para:
   1. Impedir que o site seja exibido dentro de um <iframe> de
      outro domínio (proteção contra clickjacking, já que o
      GitHub Pages não permite o cabeçalho X-Frame-Options).
   2. Aplicar o tema claro/escuro salvo (ou o do sistema)
      antes de a página ser desenhada, sem "piscar".
   3. Marcar que o JavaScript está ativo (classe "js"), para
      que as animações de entrada só escondam o conteúdo
      quando houver JavaScript para mostrá-lo de volta.
   ========================================================== */
(function () {
  'use strict';

  var raiz = document.documentElement;

  // 1. Proteção contra clickjacking
  if (window.top !== window.self) {
    raiz.hidden = true;
    try {
      window.top.location = window.self.location.href;
    } catch (erro) {
      // Se o navegador bloquear o redirecionamento, a página continua oculta.
    }
    return;
  }

  // 2. Tema: valor salvo pelo visitante ou preferência do sistema
  var temaSalvo = null;
  try {
    temaSalvo = localStorage.getItem('clinitran-tema');
  } catch (erro) {
    // Navegação privada pode bloquear o localStorage: seguimos sem ele.
  }

  var prefereEscuro = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  var tema = (temaSalvo === 'dark' || temaSalvo === 'light') ? temaSalvo : (prefereEscuro ? 'dark' : 'light');

  raiz.setAttribute('data-bs-theme', tema);

  // 3. JavaScript ativo
  raiz.classList.add('js');
})();
