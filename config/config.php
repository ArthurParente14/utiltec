<?php
define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
define('UPLOAD_DIR', ROOT . '/public/uploads');
define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/'));

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '4000');
define('DB_NAME', getenv('DB_NAME') ?: 'utiltec');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASSWORD') ?: '');
define('DB_SSL_CA', getenv('DB_SSL_CA') ?: (ROOT . '/certs/ca.pem'));

define('WHATSAPP', getenv('WHATSAPP') ?: '553798198382');
define('STORE_NAME', getenv('STORE_NAME') ?: 'Útil’Tec');
define('ADDRESS', getenv('STORE_ADDRESS') ?: 'R. Getúlio Vargas, Bambuí - MG, 38900-000, Brasil');
define('MAPS_EMBED', getenv('MAPS_EMBED') ?: '');

if (!DB_USER || !DB_PASS) {
    http_response_code(503);
    exit('Banco de dados ainda não configurado. Configure DB_USER e DB_PASSWORD nas variáveis de ambiente.');
}
