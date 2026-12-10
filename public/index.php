<?php

// Встроенный сервер PHP отдаёт публичные стили и логотип напрямую.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && in_array($path, ['/assets/shop.css', '/assets/shop-logo.svg'], true)) {
    return false;
}


$root = dirname(__DIR__);
require $root . '/src/Core/helpers.php';
require $root . '/src/Core/Router.php';
require $root . '/src/Core/View.php';
require $root . '/src/Controller/HomeController.php';
require $root . '/src/Controller/CatalogController.php';
require $root . '/src/Controller/ErrorController.php';
require $root . '/config/routes.php';

$page = readJson($root . '/dataset/pages.json');
$view = new View($root . '/views', $page['store_name']);
$error = new ErrorController($view);

$routes = loadRoutes($root . '/dataset/routes.csv', [
    'HomeController' => new HomeController($view, $page),
    'CatalogController' => new CatalogController($view),
    'ErrorController' => $error,
]);

$router = new Router($routes, Closure::fromCallable([$error, 'notFound']));
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
