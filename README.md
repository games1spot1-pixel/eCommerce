# Mini Store (PHP)

A minimal vanilla-PHP online store: **user registration/login**, **product CRUD**, and an
**atomic checkout** that demonstrates a SQL transaction (create order + decrement stock).

No frameworks. PSR-4 autoloading, layered design: `Controller → Service → Repository → PDO`.

## Requirements

- PHP >= 8.2 with `pdo_sqlite`
- Composer

## Setup

```bash
composer install
cp .env.example .env            # adjust DB_DSN if needed (default: sqlite data.sqlite)
php -r "(new PDO('sqlite:data.sqlite'))->exec(file_get_contents('schema.sql'));"
composer dump-autoload          # optional: use vendor/autoload.php instead of the built-in loader
php -S localhost:8000 -t public # public/ is the ONLY web-accessible directory
```

Open http://localhost:8000 — register, log in, add products, buy them.

## Quality tools

```bash
composer fix      # PHP-CS-Fixer (PSR-12)
composer analyse  # PHPStan level 8
composer test     # PHPUnit (in-memory SQLite; tests load schema.sql)
composer check    # all three
```

GitHub Actions runs style + analysis + tests on every push/PR: `.github/workflows/ci.yml`.

## Structure

```text
config/database.php        PDO factory from env vars
public/index.php           front controller: tiny array router + composition root
src/Controller/            thin HTTP layer (Auth, Product CRUD, Order)
src/Model/                 readonly value objects (User, Product)
src/Repository/            all SQL via prepared statements (PDO)
src/Service/               business logic: AuthService (password_hash/verify),
                           CheckoutService (SQL transaction: order + stock)
templates/                 plain PHP views escaped with e() (XSS-safe)
tests/                     PHPUnit unit tests incl. rollback verification
schema.sql                 users / products / orders
```

## Best practices used

- `declare(strict_types=1)` everywhere; typed properties & return types
- PSR-4 autoloading (`App\` → `src/`), namespaced classes
- Constructor injection / composition (no inheritance trees)
- Prepared statements only (SQL injection safe)
- `password_hash()` / `password_verify()` for credentials
- Output escaping (`htmlspecialchars`) for XSS protection
- `session_regenerate_id(true)` after login (session fixation)
- Redirect-after-POST + flash messages
- Atomic multi-step action via `beginTransaction()/commit()/rollBack()`
- Env-based config; `.env` gitignored; `.env.example` documents variables
- CI pipeline: PHP-CS-Fixer + PHPStan + PHPUnit
