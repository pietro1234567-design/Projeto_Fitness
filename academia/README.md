<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## PULSO Fitness

Aplicação de academia em Laravel com páginas públicas de professores, planos e modalidades, além de uma agenda para reservar e cancelar aulas. Os cadastros e as reservas são armazenados em arquivos JSON em `storage/app/data`; a aplicação não consulta nem grava dados em banco de dados.

### Executar no Docker

Instale as dependências PHP uma vez e inicie o container existente:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
php artisan key:generate
docker compose up -d --build
```

Se o `.env` já tiver uma `APP_KEY`, não a regenere. Abra [http://localhost:8000](http://localhost:8000). Não é necessário executar `php artisan migrate`.
O container instala as dependências PHP na imagem e as mantém em um volume Docker, fora do compartilhamento de arquivos do Windows. Se `composer.json` ou `composer.lock` mudar, atualize as dependências do container com `docker compose exec laravel composer install` (e execute `composer install` no host se também usar os comandos PHP locais).
O Docker usa `host.docker.internal` para acessar o MySQL instalado no Windows. Mantenha o banco `academia`, o usuário `root` e a senha definidos em `.env` compatíveis com o MySQL local.

### Área administrativa

Defina `FITNESS_ADMIN_PASSWORD` no arquivo `.env` local para habilitar o login em `/admin/login` (por exemplo, gere uma senha aleatória com `php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"`). A senha não deve ser compartilhada nem adicionada ao repositório. O painel permite cadastrar, editar, ativar/desativar e excluir professores, planos e modalidades; aulas vinculadas não podem ser excluídas e podem ser canceladas pelo painel.

As imagens de professores e modalidades são informadas como URLs. Para alterar a agenda inicial, edite `storage/app/data/classes.json`; os agendamentos feitos pelos alunos são gravados no mesmo arquivo.

### Rotas públicas

- `/professores` e `/professores/{slug}`
- `/planos` e `/planos/{slug}`
- `/modalidades` e `/modalidades/{slug}`
- `/aulas` para consultar e agendar; a confirmação oferece o cancelamento da reserva

### Testes

```powershell
php artisan test
```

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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
