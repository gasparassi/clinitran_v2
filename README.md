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

## Páginas do site

O site tem 6 páginas, ligadas pelo menu fixo. As páginas internas têm cabeçalho próprio com trilha de navegação
(breadcrumb).

| Página | Arquivo | Conteúdo |
|---|---|---|
| **Início** | `index.html` | Boas-vindas sobre vídeo de fundo, indicador "aberto/fechado", carrossel, serviços em destaque, atalhos e chamada para agendar |
| **Serviços** | `paginas/servicos.html` | Cards com filtro por categoria, busca e modal de detalhes |
| **Simulador** | `paginas/simulador.html` | "Qual exame eu preciso?": roteiro de exames, documentos e validade estimada da CNH |
| **Sobre nós** | `paginas/sobre.html` | História, números animados, missão, visão e valores |
| **Dúvidas** | `paginas/duvidas.html` | Perguntas frequentes em accordion e atalho para o WhatsApp |
| **Contato** | `paginas/contato.html` | Endereço, telefones, horários, mapa sob demanda e formulário |

Todas as páginas têm o mesmo menu, rodapé e Política de Privacidade (modal).

## Funcionalidades

**Bootstrap personalizado** (em `css/style.css`): navbar, carousel, cards, buttons, modal, formulários,
accordion, breadcrumb e toast, todos com a identidade visual da marca.

**JavaScript próprio**, organizado por página:

| Arquivo | Usado em | Funcionalidades |
|---|---|---|
| `js/dados.js` | todas | Lista de serviços e dados de contato da clínica |
| `js/main.js` | todas | Tema claro/escuro salvo no navegador, menu, barra de progresso, botão voltar ao topo, animações de entrada, status "aberto/fechado" e criação dos cards |
| `js/inicio.js` | Início | Pausa do vídeo e cards dos serviços em destaque |
| `js/servicos.js` | Serviços | Filtro por categoria, busca sem acentos e modal preenchido dinamicamente |
| `js/simulador.js` | Simulador | Regras por situação e categoria, cálculo de idade e validade da CNH (10, 5 ou 3 anos) |
| `js/sobre.js` | Sobre nós | Números animados e figura com efeito 3D |
| `js/contato.js` | Contato | Validação completa do formulário, máscara de telefone, contador, campo de data condicional, envio pelo WhatsApp ou e-mail, copiar endereço e mapa sob demanda |

As páginas conversam entre si pelo endereço (URL): um destaque do Início abre o serviço já detalhado na página
de Serviços, e os botões "Quero agendar" (Serviços) e "Agendar com este roteiro" (Simulador) levam ao Contato com
o assunto e a mensagem preenchidos.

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
├── index.html                          # Página inicial
├── Descrição Empresa Clinitran.docx    # Documento de planejamento e identidade visual
├── Descrição Empresa Clinitran.pdf
├── README.md
├── paginas/
│   ├── servicos.html
│   ├── simulador.html
│   ├── sobre.html
│   ├── duvidas.html
│   └── contato.html
├── css/
│   ├── style.css                       # Estilo próprio (personaliza o Bootstrap)
│   ├── bootstrap.min.css               # Bootstrap 5.3.9
│   ├── bootstrap-icons.min.css         # Bootstrap Icons 1.13.2 (+ arquivos .woff/.woff2)
│   └── exo-2*.woff2, nunito-sans.woff2 # Fontes da marca
├── js/
│   ├── tema.js                         # Tema claro/escuro e proteção contra clickjacking (carregado no início)
│   ├── dados.js                        # Serviços e contato (compartilhados entre as páginas)
│   ├── main.js                         # Funções comuns a todas as páginas
│   ├── inicio.js, servicos.js, simulador.js, sobre.js, contato.js   # Um script por página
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
- **dados recebidos pela URL:** o Contato só aceita um assunto da lista, trata a mensagem como texto e limpa o
  endereço depois de preencher o formulário;
- **privacidade (LGPD):** nenhum dado pessoal é gravado; o mapa só é carregado com a permissão do visitante;
  links externos usam `rel="noopener noreferrer"`.

## Responsividade

O site é 100% responsivo: usa o grid do Bootstrap (cards em uma coluna no celular, duas no tablet e três no
computador) e media queries próprias. Foi testado em 10 tamanhos de tela, de 320 px a 2560 px, sem rolagem
lateral em nenhuma das 6 páginas.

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
