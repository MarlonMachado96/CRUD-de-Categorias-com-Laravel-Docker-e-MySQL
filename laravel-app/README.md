<h1>CRUD de Categorias com Laravel, Docker e MySQL</h1>

Projeto avaliativo com foco em Backend utilizando Laravel, Docker e MySQL, implementando CRUD simples de Categorias.

<h2>Pré-requisitos</h2>

- Docker Desktop instalado e em execução
- Git

<h2>Como executar</h2>

1. Clonar este repositório:

```
git clone https://github.com/MarlonMachado96/CRUD-de-Categorias-com-Laravel-Docker-e-MySQL.git
cd CRUD-de-Categorias-com-Laravel-Docker-e-MySQL
```

2. Subir os serviços com Docker:

```
docker compose up -d
```

3. Instalar dependências e preparar a aplicação (dentro do container `app`):

```
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

4. Acessar no navegador:

- Aplicação: `http://localhost:8080/`
- CRUD de Categorias: `http://localhost:8080/categories`

<h2>Banco de dados</h2>

- Serviço Docker: `db`
- Configuração em `.env.example`:
  - `DB_CONNECTION=mysql`
  - `DB_HOST=db`
  - `DB_PORT=3306`
  - `DB_DATABASE=laravel`
  - `DB_USERNAME=laravel`
  - `DB_PASSWORD=secret`
- Porta exposta no host: `3307` (para conexão externa, use `127.0.0.1:3307`)

<h2>CRUD de Categorias</h2>

- Model: `app/Models/Category.php`
- Migration: `database/migrations/2025_11_20_000001_create_categories_table.php`
- Controller: `app/Http/Controllers/CategoryController.php`
- Rotas: `routes/web.php` (import em `routes/web.php:4` e `Route::resource('categories', CategoryController::class);`)
- Views: `resources/views/categories/index.blade.php`, `create.blade.php`, `edit.blade.php`

<h2>Observações</h2>

- Não versionar `.env`, `vendor/` e arquivos gerados; usar `.env.example`.
- Nginx exposto em `8080` para evitar conflitos de porta.

<hr />

Documentação original do Laravel segue abaixo para referência.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
