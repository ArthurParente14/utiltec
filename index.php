<?php
require __DIR__ . '/config/config.php';
require APP . '/core/helpers.php';
spl_autoload_register(function ($c) {
    foreach (['core', 'models', 'controllers'] as $d) {
        $f = APP . "/$d/$c.php";
        if (is_file($f)) { require $f; return; }
    }
});
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

$routes = [
    'home' => ['Home', 'index'],
    'home/items' => ['Home', 'items'],
    'admin' => ['Admin', 'dashboard'],
    'admin/login' => ['Admin', 'login'],
    'admin/logout' => ['Admin', 'logout'],
    'admin/profile' => ['Admin', 'profile'],
    'admin/profile/save' => ['Admin', 'profileSave'],
    'admin/user/create' => ['Admin', 'userCreate'],
    'admin/supplier' => ['Admin', 'supplierSave'],
    'admin/supplier/delete' => ['Admin', 'supplierDelete'],
    'admin/category' => ['Admin', 'categorySave'],
    'admin/category/delete' => ['Admin', 'categoryDelete'],
    'admin/product' => ['Admin', 'productForm'],
    'admin/product/save' => ['Admin', 'productSave'],
    'admin/product/delete' => ['Admin', 'productDelete'],
];
$r = $_GET['r'] ?? 'home';
if (!isset($routes[$r])) { http_response_code(404); exit('Página não encontrada'); }
[$c, $m] = $routes[$r];
$class = $c . 'Controller';
(new $class)->$m();
