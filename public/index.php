<?php

declare(strict_types=1);

/**
 * Front controller: tiny array router. public/ is the only web root.
 */

use App\Controller\AuthController;
use App\Controller\OrderController;
use App\Controller\ProductController;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use App\Service\AuthService;
use App\Service\CheckoutService;

error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') === '1' ? '1' : '0');

spl_autoload_register(static function (string $class): void {
    $path = dirname(__DIR__) . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (str_starts_with($class, 'App\\') && is_file($path)) {
        require $path;
    }
});

require dirname(__DIR__) . '/config/database.php';

session_start();

$pdo = db();

// Helpers available to controllers/templates -------------------------------

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); // XSS escaping
}

/** @param array<string, mixed> $data Variables extracted into the template */
function render(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require dirname(__DIR__) . "/templates/{$template}.php";
    $content = ob_get_clean();
    require dirname(__DIR__) . '/templates/layout.php';
}

function flash(string $message, bool $error = false): void
{
    $_SESSION['flash'][] = ['message' => $message, 'error' => $error];
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }
}

// Composition root ----------------------------------------------------------

$userRepo = new UserRepository($pdo);
$productRepo = new ProductRepository($pdo);
$orderRepo = new OrderRepository($pdo);

$auth = new AuthController(new AuthService($userRepo));
$products = new ProductController($productRepo);
$orders = new OrderController(new CheckoutService($pdo, $productRepo, $orderRepo), $orderRepo);

// Route table: "METHOD /path" => handler ({param} segments passed as params)

$routes = [
    'GET /' => static function (): void {
        header('Location: /products');
        exit;
    },
    'GET /register' => [$auth, 'showRegister'],
    'POST /register' => [$auth, 'register'],
    'GET /login' => [$auth, 'showLogin'],
    'POST /login' => [$auth, 'login'],
    'GET /logout' => [$auth, 'logout'],
    'GET /products' => static function () use ($products): void {
        requireLogin();
        $products->index();
    },
    'POST /products' => static function () use ($products): void {
        requireLogin();
        $products->create();
    },
    'GET /products/{id}/edit' => static function (array $p) use ($products): void {
        requireLogin();
        $products->edit($p);
    },
    'POST /products/{id}' => static function (array $p) use ($products): void {
        requireLogin();
        $products->update($p);
    },
    'POST /products/{id}/delete' => static function (array $p) use ($products): void {
        requireLogin();
        $products->destroy($p);
    },
    'POST /products/{id}/order' => static function (array $p) use ($orders): void {
        requireLogin();
        $orders->store($p);
    },
    'GET /orders' => static function () use ($orders): void {
        requireLogin();
        $orders->index();
    },
];

// Dispatch -------------------------------------------------------------------

$method = $_SERVER['REQUEST_METHOD'];
$path = (string) (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$params = [];
$handler = null;

foreach ($routes as $definition => $action) {
    [$routeMethod, $pattern] = explode(' ', $definition, 2);
    $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
    if ($routeMethod === $method && preg_match($regex, $path, $params)) {
        $handler = $action;
        break;
    }
}

if ($handler === null) {
    http_response_code(404);
    render('error', ['title' => 'Not found', 'message' => 'Page not found.']);
    exit;
}

$handler(array_filter($params, 'is_string', ARRAY_FILTER_USE_KEY));
