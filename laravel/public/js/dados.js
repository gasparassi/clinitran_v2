/* ==========================================================
   Clinitran Exames - dados.js
   Informações usadas em mais de uma página: contato da
   clínica e lista de serviços. Ficam "congeladas"
   (Object.freeze) para não serem alteradas por engano.
   ========================================================== */
'use strict';

const CLINITRAN = Object.freeze({
  // Na versão Laravel, os dados vêm do painel (js/dados-contato.js, carregado
  // antes deste arquivo). Os valores abaixo são a reserva se ele faltar.
  contato: window.CLINITRAN_CONTATO || Object.freeze({
    whatsapp: '5527998330777',
    email: 'contato@clinitran.com.br',
    endereco: 'R. Ettore Dalmaschio, 85 - Vila Nova, Colatina - ES, 29702-140',
    abre: 8,     // 08h
    fecha: 17    // 17h
  })

});
