<?php
$localConfigFile = __DIR__ . '/config.local.php';
$productionConfigFile = __DIR__ . '/config.production.php';
$requestedEnvironment = getenv('APP_ENV');
$appEnvironment = $requestedEnvironment === false
    ? (is_file($productionConfigFile) ? 'production' : 'local')
    : strtolower(trim($requestedEnvironment));

if (!in_array($appEnvironment, ['local', 'production'], true)) {
    throw new RuntimeException('APP_ENV must be local or production.');
}

$configFile = $appEnvironment === 'production'
    ? $productionConfigFile
    : (is_file($localConfigFile) ? $localConfigFile : __DIR__ . '/config.sample.php');

if (!is_file($configFile)) {
    throw new RuntimeException('The selected application configuration file is missing.');
}

$config = require $configFile;
if (!is_array($config) || ($config['APP_ENV'] ?? $appEnvironment) !== $appEnvironment) {
    throw new RuntimeException('The selected application configuration is invalid.');
}

define('APP_ENV', $appEnvironment);
$GLOBALS['app_config'] = $config;

try {
    $pdo = new PDO(
        'mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4',
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('A database connection error occurred. Please try again later.');
}
