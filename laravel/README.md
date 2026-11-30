# Clinitran Exames: versão Laravel com painel

Versão do site da Clinitran em **Laravel 13 + Blade**, com painel administrativo em **Filament 5** para o
cliente alterar o conteúdo sem mexer no código. O site estático original continua na raiz do repositório.

**Requisitos:** PHP 8.3+ (testado no 8.5) com as extensões `pdo_sqlite`, `intl`, `mbstring` e `zip`, e o Composer.

## Como rodar

```sh
cd laravel
composer install            # também publica os arquivos do Filament em public/
cp .env.example .env
php artisan key:generate
php artisan migrate --seed  # cria o banco SQLite e a paleta original
php artisan make:filament-user
php artisan serve
```

- Site: <http://localhost:8000>
- Painel: <http://localhost:8000/admin> (entre com o usuário criado pelo `make:filament-user`)

## O que já está pronto

| Parte | Onde |
|---|---|
| Página inicial em Blade (layout, menu, rodapé e modal como componentes) | `resources/views/` e `app/Http/Controllers/InicioController.php` |
| Cores da marca no banco, servidas em `/css/tema.css` | `app/Models/Cor.php` e `app/Http/Controllers/TemaCssController.php` |
| Painel: editar as cores, restaurar a paleta original | `app/Filament/Resources/Cores/` |
| Textos da página inicial no banco (35 campos, incluindo título e descrição para o Google) | `app/Models/Texto.php` |
| Painel: editar os textos por seção, restaurar o texto original | `app/Filament/Resources/Textos/` |
| Carrossel no banco: imagem, descrição, título e texto de cada slide | `app/Models/Slide.php` |
| Painel: enviar imagens, criar, reordenar (arrastar), ocultar e restaurar slides | `app/Filament/Resources/Slides/` |
| Página de contato em Blade (`/contato`); o endereço antigo `paginas/contato.html` redireciona mantendo os parâmetros | `resources/views/paginas/contato.blade.php` |
| Página de serviços em Blade (`/servicos` e `/servicos/{id}`); serviços cadastrados no painel | `app/Models/Servico.php` e `app/Filament/Resources/Servicos/` |
| Página de dúvidas em Blade (`/duvidas`); perguntas e respostas (Markdown) cadastradas no painel | `app/Models/Duvida.php` e `app/Filament/Resources/Duvidas/` |
| Página Sobre nós em Blade (`/sobre`); textos, números e imagem da clínica editáveis em Textos do site | `resources/views/paginas/sobre.blade.php` |
| Página do simulador em Blade (`/simulador`); textos editáveis, regras da CNH em `App\Conteudo\SimuladorCnh` | `resources/views/paginas/simulador.blade.php` |
| Textos globais: menu, rodapé e política de privacidade (Markdown) | `app/Conteudo/TextosPadrao.php` (página `global`) |
| Dados de contato (telefones, e-mail, endereço, horário) | `app/Models/Contato.php` e `app/Filament/Pages/DadosContato.php` |

### Dados de contato

Telefones são guardados só com dígitos e DDD; a formatação "(27) 3120-3502" e os links `tel:` e `wa.me` são
gerados a partir deles. Na política de privacidade (e em outros textos em Markdown), `{email}`, `{telefone}` e
`{whatsapp}` e `{horario}` (ex.: "8h às 17h") são trocados pelos dados atuais.


### Imagens enviadas pelo painel

Ficam em `public/uploads/` (fora do git; `slides/` para o carrossel e `paginas/` para imagens de textos, como a da página Sobre), sem precisar de `storage:link`. Em produção, essa pasta precisa ter
permissão de escrita e entrar no backup. Aceita JPG, PNG e WebP de até 2 MB; SVG não é aceito porque pode conter
script.

### Como adicionar um texto editável

1. Inclua a chave em `app/Conteudo/TextosPadrao.php`, com seção, rótulo, tipo e o texto original.
2. Use `{{ $t['sua.chave'] }}` na view (ou `Texto::daPagina('pagina')` em outra página).
3. Rode `php artisan db:seed --class=TextoSeeder`. Ele só cria o que falta e não apaga o que o cliente já editou.

Todas as páginas do site são Blade. Os endereços do site estático (`index.html` e `paginas/*.html`) redirecionam
para as rotas novas (301), mantendo parâmetros como `?servico=2` e `?assunto=...&mensagem=...`.

## Sem JavaScript

O site público não carrega nenhum JavaScript (a CSP da página usa `script-src 'none'`). Tudo é montado no servidor,
com Blade, ou feito em CSS:

| Recurso | Como funciona |
|---|---|
| Tema claro/escuro e pausar animação | Links que gravam a escolha em cookie (`PreferenciasController`) |
| Status "aberto/fechado" | Calculado em PHP (`Contato::statusAtendimento`) |
| Menu do celular, carrossel, perguntas frequentes | HTML e CSS (`:has()`, rádios/checkbox escondidos, `<details name>`) |
| Animação de entrada, barra de progresso, menu ao rolar, botão topo | CSS com `animation-timeline` (sem suporte, o conteúdo aparece normalmente) |
| Filtro e busca de serviços, simulador | Formulários GET, calculados no servidor (`Servico::filtrar`, `SimuladorCnh`) |
| Formulário de contato | POST validado em PHP (`FormularioContato`); nada é gravado, nem na sessão |
| Mapa | Link que recarrega a página com `?mapa=1` |
| Política de privacidade e detalhes de cada serviço | Páginas próprias (`/privacidade`, `/servicos/{id}`) |

O painel (`/admin`) é o Filament, que usa JavaScript próprio (Livewire).

## Acesso ao painel

Não há cadastro público. Todo usuário criado com `php artisan make:filament-user` pode entrar no painel
(ver `User::canAccessPanel`).

## Testes

```sh
php artisan test
```
