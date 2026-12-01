# Sistema de Enquetes

Aplicação Laravel para publicar enquetes e receber votos do público. Qualquer visitante pode votar sem criar uma conta. A administração exige login e permissão de administrador.

[Abrir a votação pública](https://polls.vitormariano.dev.br/)

## Como funciona

- O visitante escolhe uma opção e recebe a confirmação do voto. A página mostra o total de votos e o percentual por opção.
- O sistema identifica visitantes pelo IP e usuários autenticados pelo ID da conta para evitar votos repetidos na mesma enquete.
- O administrador pode publicar enquetes com duas ou mais opções, adicionar ou remover o selo de verificação e excluir enquetes. A exclusão também remove as opções e os votos vinculados.

| Endereço | Tela |
| --- | --- |
| `/` | Enquetes públicas e resultados |
| `/polls/{poll}` | Votação e resultado de uma enquete |
| `/login` | Login |
| `/admin/dashboard` | Painel administrativo |
| `/admin/polls/create` | Formulário de criação de enquete |

## Executar localmente

Use PHP 8.2 ou superior, Composer e a extensão PDO SQLite. A interface pública e o painel usam Blade e CSS servido de `public/polls.css`.

```bash
git clone https://github.com/vitor-mpereira/polls-system-web.git
cd polls-system-web
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
php artisan serve
```

No PowerShell, use `Copy-Item .env.example .env` no passo de copiar a configuração. Mantenha `DB_CONNECTION=sqlite` para usar o banco local e abra [http://localhost:8000](http://localhost:8000).

Para testar a administração localmente, execute `php artisan db:seed`. As contas de teste estão definidas no [DatabaseSeeder](database/seeders/DatabaseSeeder.php). Use esse seeder apenas em um ambiente de desenvolvimento.

## Testes

```bash
php artisan test
```

A suíte cobre o fluxo de votação, a verificação de que a opção pertence à enquete, a publicação com duas opções e a permissão administrativa para excluir.

## Deploy na VPS

O ambiente de produção usa Docker Compose, Apache/PHP, MySQL e Caddy. O [Compose](deploy/compose.yaml) mantém o banco em uma rede interna e grava os dados em um volume persistente. O [bloco do Caddy](deploy/polls.caddy) encaminha o subdomínio para o serviço `polls-app`.

O deploy atual usa a rede externa `kanban_web`, compartilhada com o Caddy da VPS. Configure `APP_KEY`, `DB_PASSWORD` e `MYSQL_ROOT_PASSWORD` em `deploy/.env`, fora do Git. Na primeira instalação, crie uma conta administrativa com senha própria.

Dentro de `deploy/`, rode:

```bash
docker compose build polls-app &&
docker compose run --rm polls-app php artisan migrate --force &&
docker compose up -d
```

## Autor

Desenvolvido por Vitor Mariano · vitorma1992@gmail.com
