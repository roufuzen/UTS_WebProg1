<?php
// Router untuk PHP built-in server:  php -S localhost:8000 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/api/touring(/\d+)?/?$#', $path)) {
    require __DIR__ . '/api/index.php';
    return true;
}
return false;
