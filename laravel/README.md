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

As outras páginas (serviços, simulador, sobre, dúvidas e contato) ainda são as cópias estáticas em
`public/paginas/`. Elas já carregam as cores do painel.

## Acesso ao painel

Não há cadastro público. Todo usuário criado com `php artisan make:filament-user` pode entrar no painel
(ver `User::canAccessPanel`).

## Testes

```sh
php artisan test
```
