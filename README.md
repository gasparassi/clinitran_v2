# Clinitran Exames – Exames médicos e psicotécnicos para CNH

Site institucional da **Clinitran Exames**, clínica de trânsito em Colatina (ES) que realiza exames médicos e
psicotécnicos para CNH: renovação, primeira habilitação, adição e mudança de categoria, de A a E.

Trabalho final do **Módulo I – Desenvolvimento Web Front-end** da Pós-graduação em Desenvolvimento Web do
**IFSULDEMINAS**, desenvolvido por **Elias Eder Gasparassi**.

**Tecnologias:** HTML5, CSS3, Bootstrap 5.3 e JavaScript (ES6+), sem servidor e sem dependências externas.

## Demonstração

- Site publicado no GitHub Pages: <https://gasparassi.github.io/clinitran_v2/>
- Código-fonte: <https://github.com/gasparassi/clinitran_v2>

Também funciona sem servidor: basta abrir o `index.html` no navegador.

## Seções do site

| Seção | Conteúdo |
|---|---|
| **Início** | Boas-vindas sobre vídeo de fundo, indicador "aberto/fechado" e carrossel de imagens |
| **Serviços** | Cards com filtro por categoria, busca e modal de detalhes |
| **Simulador** | "Qual exame eu preciso?": roteiro de exames, documentos e validade estimada da CNH |
| **Sobre nós** | História, números animados, missão, visão e valores |
| **Dúvidas** | Perguntas frequentes em accordion |
| **Contato** | Endereço, telefones, horários, mapa sob demanda e formulário |
| **Rodapé** | Navegação, atendimento e Política de Privacidade (modal) |

## Funcionalidades

**Bootstrap personalizado** (em `css/style.css`): navbar, carousel, cards, buttons, modal, formulários,
accordion e toast, todos com a identidade visual da marca.

**JavaScript próprio** (em `js/main.js`):

- cards de serviços gerados a partir de um array, com filtro por categoria e busca sem acentos;
- modal preenchido dinamicamente, com botão que leva os dados ao formulário;
- simulador com regras por situação e categoria, cálculo de idade e validade da CNH (10, 5 ou 3 anos);
- validação completa do formulário, máscara de telefone, contador de caracteres e campo de data condicional;
- envio da mensagem pronta pelo WhatsApp ou e-mail do visitante;
- status "aberto/fechado" pelo horário real e destaque do dia atual;
- tema claro/escuro salvo no navegador, barra de progresso, link ativo no menu, botão voltar ao topo,
  animações de entrada, números animados, efeito 3D, pausa do vídeo, copiar endereço e mapa carregado sob demanda.

## Identidade visual

| Função | Cor | Código |
|---|---|---|
| Principal | Laranja Fachada | `#E07B2E` |
| Principal (botões) | Laranja Escuro | `#B85A16` |
| Secundária | Dourado Placa | `#C9A227` |
| Destaque | Azul Sinalização | `#1D5FA6` |
| Escura | Asfalto | `#2B2F36` |
| Fundo claro | Branco Placa | `#FFF8F1` |

Fontes: **Exo 2** (títulos) e **Nunito Sans** (textos), ambas com licença SIL OFL e hospedadas no próprio projeto.

As escolhas estão explicadas no documento **Descrição Empresa Clinitran** (`.docx` e `.pdf`).

## Estrutura de pastas

```
elias_eder_gasparassi/
├── index.html                          # Página única com todas as seções
├── Descrição Empresa Clinitran.docx    # Documento de planejamento e identidade visual
├── Descrição Empresa Clinitran.pdf
├── README.md
├── css/
│   ├── style.css                       # Estilo próprio (personaliza o Bootstrap)
│   ├── bootstrap.min.css               # Bootstrap 5.3.9
│   ├── bootstrap-icons.min.css         # Bootstrap Icons 1.13.2 (+ arquivos .woff/.woff2)
│   └── exo-2*.woff2, nunito-sans.woff2 # Fontes da marca
├── js/
│   ├── main.js                         # Funcionalidades do site
│   ├── tema.js                         # Tema claro/escuro e proteção contra clickjacking
│   └── bootstrap.bundle.min.js         # Bootstrap 5.3.9
├── imagens/                            # Logo, símbolo, ilustrações e capa do vídeo
└── videos/                             # Vídeo de fundo (WebM e MP4)
```

## Segurança

Como o GitHub Pages não permite configurar cabeçalhos HTTP, as proteções estão no próprio código:

- **Content Security Policy** rígida: só carrega arquivos do próprio site, sem código JavaScript ou CSS dentro do HTML;
  a única exceção é o mapa do Google;
- **sem CDN:** Bootstrap, ícones e fontes ficam no repositório;
- **Trusted Types** e criação de conteúdo apenas com `createElement`/`textContent`, o que impede a injeção de código (XSS);
- **anti-clickjacking:** o site não abre dentro de iframes de outros domínios;
- **formulário:** validação, limites de tamanho, honeypot contra robôs e intervalo mínimo entre envios;
- **privacidade (LGPD):** nenhum dado pessoal é gravado; o mapa só é carregado com a permissão do visitante;
  links externos usam `rel="noopener noreferrer"`.

## Responsividade

O site é 100% responsivo: usa o grid do Bootstrap (cards em uma coluna no celular, duas no tablet e três no
computador) e media queries próprias. Foi testado em 10 tamanhos de tela, de 320 px a 2560 px, sem rolagem
lateral em nenhum deles.

| Tela | Tamanhos testados | Adaptações |
|---|---|---|
| Celular | 320, 360, 375 e 414 px | Menu recolhido, colunas empilhadas, espaçamento reduzido, filtros em várias linhas e textos compactos |
| Celular deitado | 844 × 390 px | Início mais baixo, carrossel menor e indicador de rolagem oculto |
| Tablet | 768 e 1024 px | Cards em duas colunas e menu recolhido até 992 px |
| Notebook | 1280 × 720 px | Início compacto em telas baixas, com o título ajustado também pela altura |
| Monitores grandes | 1920 e 2560 px | Conteúdo mais largo (1560 e 1880 px) e textos proporcionalmente maiores |

- O título principal usa `clamp()`, que considera a largura e a altura da tela.
- Botões, links e indicadores do carrossel têm área de toque de no mínimo 24 px (WCAG 2.2).
- Imagens e vídeo se ajustam à largura disponível sem distorção (`img-fluid`, `object-fit` e `aspect-ratio`).

## Acessibilidade

- Atalho "Pular para o conteúdo", foco visível, textos alternativos, atributos ARIA e contraste adequado.
- Respeita a opção "reduzir movimento" do sistema: o vídeo começa pausado e as animações são desativadas.

## Como publicar no GitHub Pages

1. Envie os arquivos para um repositório no GitHub (branch `main`).
2. Em **Settings → Pages**, escolha **Deploy from a branch**, branch `main`, pasta `/ (root)`.
3. Após alguns minutos, o site estará em <https://gasparassi.github.io/clinitran_v2/>.

## Uso de Inteligência Artificial

A logomarca, as imagens, o vídeo e os textos do site foram gerados com auxílio de Inteligência Artificial e
revisados para a identidade, os serviços e o público da Clinitran Exames. Os detalhes estão na seção 9 do
documento **Descrição Empresa Clinitran**.

## Créditos e licenças

- [Bootstrap](https://getbootstrap.com/) e [Bootstrap Icons](https://icons.getbootstrap.com/), licença MIT.
- Fontes [Exo 2](https://fonts.google.com/specimen/Exo+2) e [Nunito Sans](https://fonts.google.com/specimen/Nunito+Sans), licença SIL Open Font License.

As informações sobre exames e validade da CNH são orientativas. Confirme sempre no Detran-ES.
