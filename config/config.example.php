<?php
// Copie este arquivo para config.php e preencha as configurações do seu ambiente.
define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
define('UPLOAD_DIR', ROOT . '/public/uploads');
define('BASE', rtrim(str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

define('DB_HOST', 'localhost');
define('DB_NAME', 'utiltec');
define('DB_USER', 'root');
define('DB_PASS', ''); // Preencha com a senha do MySQL local, se houver.

define('WHATSAPP', 'SEU_NUMERO_COM_DDI_DDD');
define('STORE_NAME', 'Nome da loja');
define('ADDRESS', 'Endereço da loja');
define('MAPS_EMBED', 'URL_DO_EMBED_DO_GOOGLE_MAPS');
