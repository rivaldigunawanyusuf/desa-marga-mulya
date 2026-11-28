<?php

$publicPath = __DIR__.'/public';

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'
);

// Tolak eksekusi atau unduhan langsung file .php apa pun; teruskan seluruh request ke front controller Laravel.
if ($uri !== '/' && ! preg_match('#\.php($|/)#i', $uri) && is_file($publicPath.$uri)) {
    return false;
}

require_once $publicPath.'/index.php';
