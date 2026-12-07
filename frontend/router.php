<?php
// Servidor local de desenvolvimento: mantém os links antigos do dashboard.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (in_array($path, ['/', '/index.html', '/index.php'], true)) {
    require __DIR__ . '/index.php';
    return true;
}
return false;
